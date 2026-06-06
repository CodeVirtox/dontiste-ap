<div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
    <h3 class="mb-4 text-lg font-semibold text-slate-900">{{ __('site.leave_review_title') }}</h3>

    @if ($submitted)
        <div class="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 p-3 text-sm text-emerald-700">
            {{ __('site.review_submitted') }}
        </div>
    @endif

    <form wire:submit="submit" class="space-y-4">
        <div>
            <label class="mb-1 block text-sm text-slate-600">{{ __('site.full_name') }}</label>
            <input type="text" wire:model.defer="name" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
            @error('name') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="mb-1 block text-sm text-slate-600">{{ __('site.rating') }}</label>
            <select wire:model.defer="rating" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                @foreach (range(1, 5) as $value)
                    <option value="{{ $value }}">{{ $value }}</option>
                @endforeach
            </select>
            @error('rating') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="mb-1 block text-sm text-slate-600">{{ __('site.review_message') }}</label>
            <textarea wire:model.defer="message" rows="4" class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm"></textarea>
            @error('message') <span class="text-xs text-red-600">{{ $message }}</span> @enderror
        </div>

        <button type="submit" class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
            {{ __('site.submit_review') }}
        </button>
    </form>
</div>
