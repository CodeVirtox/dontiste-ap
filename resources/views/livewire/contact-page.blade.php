<section class="mx-auto max-w-6xl px-4 py-16">
    <div class="mb-8">
        <h1 class="text-4xl font-bold text-slate-900">{{ __('site.contact_page_title') }}</h1>
        <p class="mt-2 text-slate-600">{{ __('site.contact_page_description') }}</p>
    </div>

    <div class="grid gap-8 lg:grid-cols-2">
        <livewire:contact-form />

        <div class="space-y-5">
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="mb-3 text-xl font-semibold text-slate-900">{{ __('site.clinic_info') }}</h2>
                <p class="text-sm text-slate-600">{{ $settings?->address ?: __('site.location_fallback_address') }}</p>
                <p class="mt-2 text-sm text-slate-600">{{ $settings?->phone }}</p>
                <p class="text-sm text-slate-600">{{ $settings?->email }}</p>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="mb-3 text-xl font-semibold text-slate-900">{{ __('site.working_hours') }}</h2>
                <ul class="space-y-2 text-sm text-slate-600">
                    @foreach ($workingHours as $hour)
                        <li class="flex items-center justify-between">
                            <span>{{ __('site.day_'.$hour->day_of_week) }}</span>
                            <span>
                                @if ($hour->is_closed)
                                    {{ __('site.closed') }}
                                @else
                                    {{ $hour->open_time }} - {{ $hour->close_time }}
                                @endif
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="overflow-hidden rounded-2xl border border-slate-200">
                <iframe
                    title="Clinic location"
                    src="https://www.google.com/maps?q=33.5731,-7.5898&z=14&output=embed"
                    class="h-72 w-full"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                ></iframe>
            </div>
        </div>
    </div>
</section>
