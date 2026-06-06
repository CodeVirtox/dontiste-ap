<?php

namespace App\Livewire;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Service;
use App\Services\AppointmentSlotService;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\On;
use Livewire\Component;

class BookingWizard extends Component
{
    public int $step = 2;

    public ?int $serviceId = null;

    public ?string $appointmentDate = null;

    public ?string $selectedTime = null;

    public string $patientName = '';

    public string $patientPhone = '';

    public ?string $patientEmail = null;

    public ?string $message = null;

    public bool $submitted = false;

    public function mount(?int $prefillServiceId = null): void
    {
        if ($prefillServiceId && $this->services->firstWhere('id', $prefillServiceId)) {
            $this->selectService($prefillServiceId);
        }
    }

    protected function rules(): array
    {
        return [
            'serviceId' => ['required', 'exists:services,id'],
            'appointmentDate' => ['required', 'date'],
            'selectedTime' => ['required', 'date_format:H:i'],
            'patientName' => ['required', 'string', 'min:2', 'max:120'],
            'patientPhone' => ['required', 'string', 'min:8', 'max:30'],
            'patientEmail' => ['nullable', 'email', 'max:150'],
            'message' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function selectService(int $serviceId): void
    {
        if (! $this->services->firstWhere('id', $serviceId)) {
            return;
        }

        $this->serviceId = $serviceId;
        $this->appointmentDate = null;
        $this->selectedTime = null;
        $this->step = 2;
    }

    #[On('booking-service-selected')]
    public function handleServiceSelected(int $serviceId): void
    {
        $this->selectService($serviceId);
    }

    public function selectDate(string $date): void
    {
        $selectedDay = collect($this->selectableDates)->firstWhere('date', $date);

        if (! $selectedDay || $selectedDay['disabled']) {
            return;
        }

        $this->appointmentDate = $date;
        $this->selectedTime = null;
        $this->step = 3;
    }

    public function selectTime(string $time): void
    {
        if (! in_array($time, $this->availableSlots, true)) {
            return;
        }

        $this->selectedTime = $time;
        $this->step = 4;
    }

    public function back(): void
    {
        $this->step = max(2, $this->step - 1);
    }

    public function submit(): void
    {
        $this->validate([
            'serviceId' => $this->rules()['serviceId'],
            'appointmentDate' => $this->rules()['appointmentDate'],
            'selectedTime' => $this->rules()['selectedTime'],
            'patientName' => $this->rules()['patientName'],
            'patientPhone' => $this->rules()['patientPhone'],
            'patientEmail' => $this->rules()['patientEmail'],
            'message' => $this->rules()['message'],
        ]);

        $service = Service::query()->findOrFail($this->serviceId);
        $appointmentAt = Carbon::parse($this->appointmentDate.' '.$this->selectedTime);
        $firstName = trim(str($this->patientName)->beforeLast(' ')->value());
        $lastName = trim(str($this->patientName)->afterLast(' ')->value());

        if ($firstName === '' || $firstName === $lastName) {
            $firstName = $this->patientName;
            $lastName = 'Patient';
        }

        $patient = Patient::query()->firstOrCreate(
            ['phone' => $this->patientPhone],
            [
                'first_name' => $firstName,
                'last_name' => $lastName,
                'email' => $this->patientEmail,
                'last_contacted_at' => now(),
            ]
        );

        $patient->update([
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $this->patientEmail ?: $patient->email,
            'last_contacted_at' => now(),
        ]);

        Appointment::query()->create([
            'patient_id' => $patient->id,
            'service_id' => $service->id,
            'source' => 'website',
            'status' => AppointmentStatus::Pending,
            'appointment_at' => $appointmentAt,
            'duration_minutes' => $service->resolved_duration_minutes,
            'message' => $this->message,
            'is_urgent' => false,
            'paid_amount' => 0,
        ]);

        $this->submitted = true;
        $this->step = 2;
        $this->reset(['appointmentDate', 'selectedTime', 'patientName', 'patientPhone', 'patientEmail', 'message']);
    }

    /**
     * @return list<array{date: string, label: string, disabled: bool}>
     */
    public function getSelectableDatesProperty(): array
    {
        $slotService = app(AppointmentSlotService::class);
        $service = $this->selectedService;
        $duration = $service?->resolved_duration_minutes ?? 30;
        $dates = [];

        foreach (range(0, 20) as $offset) {
            $day = now()->addDays($offset)->startOfDay();
            $slots = $slotService->getAvailableSlots($day, $duration);

            $dates[] = [
                'date' => $day->toDateString(),
                'label' => $day->translatedFormat('D d M'),
                'disabled' => empty($slots),
            ];
        }

        return $dates;
    }

    /**
     * @return list<string>
     */
    public function getAvailableSlotsProperty(): array
    {
        if (! $this->appointmentDate || ! $this->selectedService) {
            return [];
        }

        return app(AppointmentSlotService::class)->getAvailableSlots(
            Carbon::parse($this->appointmentDate),
            $this->selectedService->resolved_duration_minutes
        );
    }

    public function getServicesProperty(): Collection
    {
        if (! Schema::hasTable('services')) {
            return new Collection();
        }

        return Service::query()
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
    }

    public function getSelectedServiceProperty(): ?Service
    {
        if (! $this->serviceId) {
            return null;
        }

        return $this->services->firstWhere('id', $this->serviceId);
    }

    public function render()
    {
        return view('livewire.booking-wizard');
    }
}
