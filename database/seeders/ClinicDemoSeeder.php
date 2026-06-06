<?php

namespace Database\Seeders;

use App\Enums\AppointmentStatus;
use App\Models\Appointment;
use App\Models\BeforeAfter;
use App\Models\BlogPost;
use App\Models\ClinicSetting;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\Message;
use App\Models\Patient;
use App\Models\Review;
use App\Models\Service;
use App\Models\WorkingHour;
use Illuminate\Database\Seeder;

class ClinicDemoSeeder extends Seeder
{
    public function run(): void
    {
        $services = collect([
            ['name' => 'Teeth Whitening', 'duration_minutes' => 45, 'price' => 150],
            ['name' => 'Dental Implant Consultation', 'duration_minutes' => 60, 'price' => 250],
            ['name' => 'Routine Cleaning', 'duration_minutes' => 30, 'price' => 80],
            ['name' => 'Root Canal', 'duration_minutes' => 90, 'price' => 400],
        ])->map(fn (array $service): Service => Service::firstOrCreate(
            ['name' => $service['name']],
            $service + ['is_active' => true, 'base_price' => $service['price'], 'default_duration_minutes' => $service['duration_minutes']]
        ));

        $patient = Patient::firstOrCreate(
            ['phone' => '+1-555-102-444'],
            [
                'first_name' => 'Sarah',
                'last_name' => 'Johnson',
                'email' => 'sarah.johnson@example.com',
            ]
        );

        Appointment::firstOrCreate(
            [
                'patient_id' => $patient->id,
                'appointment_at' => now()->addDay()->setTime(10, 0),
            ],
            [
                'service_id' => $services->first()?->id,
                'status' => AppointmentStatus::Pending,
                'duration_minutes' => 45,
                'source' => 'website',
                'is_urgent' => true,
                'paid_amount' => 20,
            ]
        );

        Appointment::firstOrCreate(
            [
                'patient_id' => $patient->id,
                'appointment_at' => now()->setTime(14, 0),
            ],
            [
                'service_id' => $services->last()?->id,
                'status' => AppointmentStatus::Completed,
                'duration_minutes' => 90,
                'source' => 'phone',
                'paid_amount' => 400,
            ]
        );

        Appointment::firstOrCreate(
            [
                'patient_id' => $patient->id,
                'appointment_at' => now()->addDays(2)->setTime(11, 30),
            ],
            [
                'service_id' => $services->firstWhere('name', 'Routine Cleaning')?->id,
                'status' => AppointmentStatus::Arrived,
                'duration_minutes' => 30,
                'source' => 'website',
                'paid_amount' => 30,
            ]
        );

        BlogPost::firstOrCreate(
            ['slug' => 'how-often-should-you-clean-your-teeth'],
            [
                'title' => 'How Often Should You Clean Your Teeth?',
                'content' => 'Preventive cleanings every 6 months help reduce gum disease risk.',
                'meta_title' => 'Dental Cleaning Frequency Guide',
                'meta_description' => 'A practical guide for dental cleaning frequency.',
                'status' => 'published',
                'published_at' => now()->subDays(7),
            ]
        );

        Message::firstOrCreate(
            ['email' => 'new.patient@example.com'],
            [
                'name' => 'New Patient',
                'phone' => '+1-555-214-0987',
                'subject' => 'Appointment request',
                'message' => 'I need an urgent appointment this week.',
                'status' => 'unread',
            ]
        );

        Review::firstOrCreate(
            ['patient_name' => $patient->full_name],
            [
                'patient_id' => $patient->id,
                'content' => 'Very professional team and painless experience.',
                'rating' => 5,
                'status' => 'approved',
                'approved_at' => now()->subDay(),
            ]
        );

        $invoice = Invoice::firstOrCreate(
            ['invoice_number' => 'INV-'.now()->format('Y').'-0001'],
            [
                'patient_id' => $patient->id,
                'issued_at' => now()->toDateString(),
                'due_at' => now()->addDays(10)->toDateString(),
                'status' => 'sent',
                'subtotal' => 400,
                'tax_amount' => 20,
                'discount_amount' => 0,
                'total_amount' => 420,
                'paid_amount' => 200,
                'notes' => 'First phase payment received.',
            ]
        );

        $invoice->items()->firstOrCreate(
            ['description' => 'Root Canal'],
            [
                'service_id' => $services->firstWhere('name', 'Root Canal')?->id,
                'quantity' => 1,
                'unit_price' => 400,
                'total_price' => 400,
            ]
        );

        Expense::firstOrCreate(
            ['name' => 'Sterilization Supplies', 'spent_at' => now()->toDateString()],
            [
                'amount' => 120.50,
                'category' => 'Medical Supplies',
                'notes' => 'Monthly purchase',
            ]
        );

        ClinicSetting::firstOrCreate(
            ['clinic_name' => 'Dontiste Advanced Clinic'],
            [
                'site_name' => 'Dontiste Advanced Clinic',
                'email' => 'info@clinic.test',
                'phone' => '+1-555-900-1200',
                'address' => '45 Main Street, Casablanca',
                'short_address' => '45 Main Street, Casablanca',
                'whatsapp_number' => '+212600000000',
                'facebook_url' => 'https://facebook.com',
                'instagram_url' => 'https://instagram.com',
                'hero_badge' => 'Trusted Dental Care',
                'hero_title' => 'Dr. Dontiste Clinic',
                'hero_description' => 'Modern, gentle dental care with online booking and fast follow-up.',
                'show_review_form' => true,
                'show_quick_contact' => true,
                'show_before_after' => true,
                'enable_review_submission' => true,
                'enable_quick_contact' => true,
                'email_notifications_enabled' => true,
                'whatsapp_notifications_enabled' => true,
            ]
        );

        BeforeAfter::firstOrCreate(
            ['title' => 'Veneers Smile Makeover'],
            [
                'before_image' => 'images/veneers-1.jpg',
                'after_image' => 'images/veneers-1.jpg',
                'description' => 'Cosmetic veneers transformation with natural look.',
                'is_active' => true,
            ]
        );

        foreach (range(0, 6) as $day) {
            WorkingHour::firstOrCreate(
                ['day_of_week' => $day],
                [
                    'open_time' => in_array($day, [0], true) ? null : '09:00',
                    'close_time' => in_array($day, [0], true) ? null : '18:00',
                    'is_closed' => in_array($day, [0], true),
                ]
            );
        }
    }
}
