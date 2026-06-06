<div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
    @if ($submitted)
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-700">
            {{ __('site.contact_submitted') }}
        </div>
    @endif

    <form wire:submit="submit" class="grid gap-4 {{ $compact ? 'md:grid-cols-3' : 'md:grid-cols-2' }}">
        <div>
            <label class="mb-1 block text-sm text-slate-600">{{ __('site.full_name') }}</label>
            <input type="text" wire:model.defer="name" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @error('name') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="mb-1 block text-sm text-slate-600">{{ __('site.phone') }}</label>
            <input type="text" wire:model.defer="phone" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @error('phone') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
        </div>

        @if (! $compact)
            <div>
                <label class="mb-1 block text-sm text-slate-600">{{ __('site.email_optional') }}</label>
                <input type="email" wire:model.defer="email" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @error('email') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="mb-1 block text-sm text-slate-600">{{ __('site.contact_subject') }}</label>
                <select wire:model.defer="subject" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">{{ __('site.select_subject') }}</option>
                    <option value="appointment">{{ __('site.subject_appointment') }}</option>
                    <option value="pricing">{{ __('site.subject_pricing') }}</option>
                    <option value="support">{{ __('site.subject_support') }}</option>
                    <option value="other">{{ __('site.subject_other') }}</option>
                </select>
                @error('subject') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
            </div>
        @endif

        <div class="{{ $compact ? 'md:col-span-3' : 'md:col-span-2' }}">
            <label class="mb-1 block text-sm text-slate-600">{{ __('site.review_message') }}</label>
            <textarea wire:model.defer="message" rows="{{ $compact ? 3 : 5 }}" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
            @error('message') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
        </div>

        <div class="{{ $compact ? 'md:col-span-3' : 'md:col-span-2' }}">
            <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                {{ __('site.send_message') }}
            </button>
        </div>
    </form>
</div>
