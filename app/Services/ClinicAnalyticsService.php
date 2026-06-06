<?php

namespace App\Services;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Patient;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ClinicAnalyticsService
{
    public function topServices(int $limit = 5): Collection
    {
        return Appointment::query()
            ->select([
                'services.name as service_name',
                DB::raw('COUNT(appointments.id) as total_requests'),
            ])
            ->join('services', 'services.id', '=', 'appointments.service_id')
            ->whereIn('appointments.status', [
                AppointmentStatus::Pending->value,
                AppointmentStatus::Confirmed->value,
                AppointmentStatus::Arrived->value,
                AppointmentStatus::InProgress->value,
                AppointmentStatus::Completed->value,
            ])
            ->groupBy('services.name')
            ->orderByDesc('total_requests')
            ->limit($limit)
            ->get();
    }

    public function monthlyPatientGrowth(int $months = 12): Collection
    {
        $startDate = now()->startOfMonth()->subMonths($months - 1);

        return Patient::query()
            ->select([
                DB::raw("DATE_FORMAT(created_at, '%Y-%m') as month"),
                DB::raw('COUNT(id) as total_patients'),
            ])
            ->where('created_at', '>=', $startDate)
            ->groupBy('month')
            ->orderBy('month')
            ->get();
    }

    public function dailyRevenue(): float
    {
        return (float) Invoice::query()
            ->whereDate('issued_at', now()->toDateString())
            ->sum('paid_amount');
    }

    public function monthlyRevenue(): float
    {
        return (float) Invoice::query()
            ->whereBetween('issued_at', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->sum('paid_amount');
    }

    public function monthlyRevenueVsExpenses(int $months = 12): Collection
    {
        $startDate = now()->startOfMonth()->subMonths($months - 1);

        $revenueByMonth = Invoice::query()
            ->selectRaw("DATE_FORMAT(issued_at, '%Y-%m') as month, SUM(paid_amount) as revenue")
            ->whereDate('issued_at', '>=', $startDate->toDateString())
            ->groupBy('month')
            ->pluck('revenue', 'month');

        $expenseByMonth = Expense::query()
            ->selectRaw("DATE_FORMAT(spent_at, '%Y-%m') as month, SUM(amount) as expenses")
            ->whereDate('spent_at', '>=', $startDate->toDateString())
            ->groupBy('month')
            ->pluck('expenses', 'month');

        $rows = collect();

        foreach (range($months - 1, 0) as $offset) {
            $month = now()->startOfMonth()->subMonths($offset)->format('Y-m');
            $revenue = (float) ($revenueByMonth[$month] ?? 0);
            $expenses = (float) ($expenseByMonth[$month] ?? 0);

            $rows->push([
                'month' => $month,
                'revenue' => $revenue,
                'expenses' => $expenses,
                'profit' => $revenue - $expenses,
            ]);
        }

        return $rows;
    }

    public function monthlyExpenses(): float
    {
        return (float) Expense::query()
            ->whereBetween('spent_at', [now()->startOfMonth()->toDateString(), now()->endOfMonth()->toDateString()])
            ->sum('amount');
    }

    public function monthlyProfit(): float
    {
        return $this->monthlyRevenue() - $this->monthlyExpenses();
    }

    public function totalRevenueOverall(): float
    {
        return (float) Invoice::query()->sum('paid_amount');
    }

    public function totalExpensesOverall(): float
    {
        return (float) Expense::query()->sum('amount');
    }

    public function pendingAlertsCount(): int
    {
        $unconfirmedAppointments = Appointment::query()
            ->where('status', AppointmentStatus::Pending->value)
            ->count();

        $overdueInvoices = Invoice::query()
            ->where('status', '!=', 'paid')
            ->whereDate('due_at', '<', now()->toDateString())
            ->count();

        return $unconfirmedAppointments + $overdueInvoices;
    }
}
