<?php

namespace App\Livewire;

use App\Models\WorkingHour;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Livewire\Component;

class ContactPage extends Component
{
    public function render()
    {
        $workingHours = Schema::hasTable('working_hours')
            ? WorkingHour::query()->orderBy('day_of_week')->get()
            : new Collection();

        return view('livewire.contact-page', [
            'settings' => settings(),
            'workingHours' => $workingHours,
        ])->layout('layouts.site', [
            'metaTitle' => __('site.contact_page_title'),
            'metaDescription' => __('site.contact_page_description'),
        ]);
    }
}
