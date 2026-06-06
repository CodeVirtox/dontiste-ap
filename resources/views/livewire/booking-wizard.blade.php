<div class="rounded-2xl border border-slate-200 bg-slate-50 p-6">
    @if(! $serviceId)
        <div class="rounded-xl border border-blue-200 bg-blue-50 p-5 text-blue-900">
            <p class="text-sm font-medium">{{ __('site.booking_select_service_first') }}</p>
            <a href="#services" class="mt-3 inline-flex rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">
                {{ __('site.choose_service') }}
            </a>
        </div>
    @else
    @if ($submitted)
        <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-emerald-700">
            {{ __('site.booking_success') }}
        </div>
    @endif

    <div class="mb-6 flex items-center gap-2 text-sm text-slate-600">
        <span class="{{ $step >= 2 ? 'text-blue-700 font-semibold' : '' }}">2. {{ __('site.step_date') }}</span>
        <span>/</span>
        <span class="{{ $step >= 3 ? 'text-blue-700 font-semibold' : '' }}">3. {{ __('site.step_time') }}</span>
        <span>/</span>
        <span class="{{ $step >= 4 ? 'text-blue-700 font-semibold' : '' }}">4. {{ __('site.step_details') }}</span>
    </div>

    @if ($step === 2)
        <div class="mb-5">
            <p class="text-sm text-slate-600">{{ __('site.selected_service') }}: <span class="font-semibold text-slate-900">{{ $this->selectedService?->name }}</span></p>
        </div>
        <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
            @foreach ($this->selectableDates as $day)
                <button
                    type="button"
                    wire:click="selectDate('{{ $day['date'] }}')"
                    @disabled($day['disabled'])
                    class="rounded-lg border px-3 py-3 text-sm {{ $day['disabled'] ? 'cursor-not-allowed border-slate-200 bg-slate-100 text-slate-400' : 'border-blue-200 bg-white text-slate-700 hover:border-blue-400 hover:text-blue-700' }}"
                >
                    {{ $day['label'] }}
                </button>
            @endforeach
        </div>
        <div class="mt-6">
            <button type="button" wire:click="back" class="text-sm font-semibold text-slate-500 hover:text-slate-700">{{ __('site.back') }}</button>
        </div>
    @endif

    @if ($step === 3)
        <div class="mb-5 flex items-center justify-between">
            <p class="text-sm text-slate-600">{{ __('site.date') }}: <span class="font-semibold text-slate-900">{{ $appointmentDate }}</span></p>
            <button type="button" wire:click="back" class="text-sm font-semibold text-slate-500 hover:text-slate-700">{{ __('site.back') }}</button>
        </div>
        <div class="grid grid-cols-3 gap-3 md:grid-cols-5">
            @forelse ($this->availableSlots as $slot)
                <button
                    type="button"
                    wire:click="selectTime('{{ $slot }}')"
                    class="rounded-lg border border-blue-200 bg-white px-3 py-2 text-sm text-slate-700 hover:border-blue-400 hover:text-blue-700"
                >
                    {{ $slot }}
                </button>
            @empty
                <p class="col-span-full text-sm text-slate-500">{{ __('site.no_slots') }}</p>
            @endforelse
        </div>
    @endif

    @if ($step === 4)
        <div class="mb-5 flex items-center justify-between">
            <p class="text-sm text-slate-600">
                {{ $this->selectedService?->name }} on {{ $appointmentDate }} at {{ $selectedTime }}
            </p>
            <button type="button" wire:click="back" class="text-sm font-semibold text-slate-500 hover:text-slate-700">{{ __('site.back') }}</button>
        </div>
        <form wire:submit="submit" class="grid gap-4 md:grid-cols-2">
            <div>
                <label class="mb-1 block text-sm text-slate-600">{{ __('site.full_name') }}</label>
                <input type="text" wire:model.defer="patientName" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                @error('patientName') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm text-slate-600">{{ __('site.phone') }}</label>
                <input type="text" wire:model.defer="patientPhone" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                @error('patientPhone') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="mb-1 block text-sm text-slate-600">{{ __('site.email_optional') }}</label>
                <input type="email" wire:model.defer="patientEmail" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none">
                @error('patientEmail') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="md:col-span-2">
                <label class="mb-1 block text-sm text-slate-600">{{ __('site.message_optional') }}</label>
                <textarea wire:model.defer="message" rows="3" class="w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:outline-none"></textarea>
                @error('message') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </div>
            <div class="md:col-span-2">
                <button type="submit" class="rounded-xl bg-blue-700 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-800">{{ __('site.submit_appointment') }}</button>
            </div>
        </form>
    @endif
    @endif
</div>
