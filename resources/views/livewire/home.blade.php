<div>
    <section class="relative overflow-hidden">
        <img src="{{ $settings?->hero_background_image ? asset('storage/'.$settings->hero_background_image) : asset('images/hero.png') }}" alt="Dental clinic" class="h-[72vh] w-full object-cover md:h-[78vh]">
        <div class="absolute inset-0 bg-gradient-to-r from-slate-900/75 via-slate-900/50 to-blue-900/35"></div>
        <div class="absolute inset-0">
            <div class="mx-auto flex h-full max-w-6xl items-center px-4">
                <div class="max-w-2xl text-white">
                    <p class="mb-3 text-sm uppercase tracking-[0.2em] text-blue-100">{{ $settings?->hero_badge ?: __('site.hero_badge') }}</p>
                    <h1 class="mb-4 text-4xl font-bold leading-tight md:text-6xl">
                        {{ $settings?->hero_title ?: __('site.default_doctor_name') }}
                    </h1>
                    <p class="mb-8 text-blue-100 md:text-lg">
                        {{ $settings?->hero_description ?: __('site.hero_subtitle', ['clinic' => $settings?->clinic_name ?? __('site.clinic_name')]) }}
                    </p>
                    <a href="#services" class="inline-flex rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white transition hover:bg-blue-700">
                        {{ __('site.book_appointment') }}
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="services" class="mx-auto max-w-6xl px-4 py-16">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-slate-900">{{ __('site.services_title') }}</h2>
            <p class="mt-2 text-slate-600">{{ __('site.services_subtitle') }}</p>
        </div>
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($services as $service)
            <a
                href="{{ route('home', ['service' => $service->id]) }}#booking"
                class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:border-blue-300 hover:shadow-md">
                <div class="mb-4 inline-flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-blue-700">
                    <span class="text-lg font-bold">+</span>
                </div>
                <h3 class="mb-2 text-lg font-semibold">{{ $service->name }}</h3>
                <p class="mb-4 text-sm text-slate-600">{{ $service->description ?: __('site.default_service_description') }}</p>
                <div class="flex items-center justify-between text-sm">
                    <span class="font-semibold text-blue-700">${{ number_format((float) $service->resolved_price, 2) }}</span>
                    <span class="rounded-full bg-slate-100 px-3 py-1 text-slate-700">{{ $service->resolved_duration_minutes }} {{ __('site.minutes_short') }}</span>
                </div>
            </a>
            @empty
            <p class="text-slate-500">{{ __('site.no_services') }}</p>
            @endforelse
        </div>
    </section>

    <section id="booking" class="border-y border-slate-200 bg-white">
        <div class="mx-auto max-w-6xl px-4 py-16">
            <h2 class="mb-2 text-3xl font-bold text-slate-900">{{ __('site.booking_title') }}</h2>
            <livewire:booking-wizard :prefill-service-id="$prefillServiceId" />
        </div>
    </section>

    @if ($settings?->show_before_after ?? true)
    <section id="before_after" class="mx-auto max-w-6xl px-4 py-16">
        <div class="mb-8">
            <h2 class="text-3xl font-bold text-slate-900">{{ __('site.before_after_title') }}</h2>
            <p class="mt-2 text-slate-600">{{ __('site.before_after_subtitle') }}</p>
        </div>
        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($beforeAfters as $case)
            <article class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="grid grid-cols-2 gap-2">
                    <div class="overflow-hidden rounded-xl">
                        <img src="{{ $case->before_image_url }}" alt="Before treatment" class="h-40 w-full object-cover object-top transition duration-300 group-hover:scale-105">
                    </div>
                    <div class="overflow-hidden rounded-xl">
                        <img src="{{ $case->after_image_url }}" alt="After treatment" class="h-40 w-full object-cover object-bottom transition duration-300 group-hover:scale-105">
                    </div>
                </div>
                <p class="mt-3 text-sm font-semibold text-slate-800">{{ $case->title }}</p>
                @if ($case->description)
                    <p class="mt-1 text-sm text-slate-600">{{ $case->description }}</p>
                @endif
            </article>
            @empty
                <p class="text-slate-500">{{ __('site.before_after_empty') }}</p>
            @endforelse
        </div>
    </section>
    @endif

    <section id="blog" class="mx-auto max-w-6xl px-4 py-16">
        <div class="mb-8 flex items-end justify-between">
            <div>
                <h2 class="text-3xl font-bold text-slate-900">{{ __('site.blog_title') }}</h2>
                <p class="mt-2 text-slate-600">{{ __('site.blog_subtitle') }}</p>
            </div>
            <a href="{{ route('blog.index') }}" class="text-sm font-semibold text-blue-700 hover:text-blue-800">{{ __('site.view_all') }}</a>
        </div>
        <div class="grid gap-5 md:grid-cols-3">
            @forelse ($posts as $post)
            <a href="{{ route('blog.show', $post) }}" class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                <div class="mb-4 h-40 overflow-hidden rounded-xl bg-slate-100">
                    @if ($post->featured_image)
                    <img src="{{ asset('storage/'.$post->featured_image) }}" alt="{{ $post->title }}" class="h-full w-full object-cover transition duration-300 group-hover:scale-105">
                    @endif
                </div>
                <h3 class="mb-2 text-lg font-semibold text-slate-900">{{ $post->title }}</h3>
                <p class="text-sm text-slate-600">{{ str($post->content)->stripTags()->limit(140) }}</p>
            </a>
            @empty
            <p class="text-slate-500">{{ __('site.no_blog_posts') }}</p>
            @endforelse
        </div>
    </section>

    <section id="reviews" class="bg-blue-50">
        <div class="mx-auto max-w-6xl px-4 py-16">
            <h2 class="mb-8 text-3xl font-bold text-slate-900">{{ __('site.reviews_title') }}</h2>
            <div class="grid gap-8 lg:grid-cols-3">
                <div class="space-y-5 lg:col-span-2">
                    <div class="grid gap-5 md:grid-cols-2">
                        @forelse ($reviews as $review)
                        <article class="rounded-2xl border border-blue-100 bg-white p-5">
                            <div class="mb-3 text-yellow-500">{{ str_repeat('*', max(1, min(5, (int) $review->rating))) }}</div>
                            <p class="mb-4 text-sm text-slate-700">{{ $review->content }}</p>
                            <p class="text-sm font-semibold text-slate-900">{{ $review->patient_name }}</p>
                        </article>
                        @empty
                        <p class="text-slate-500">{{ __('site.no_reviews') }}</p>
                        @endforelse
                    </div>
                </div>
                @if (($settings?->show_review_form ?? true) && ($settings?->enable_review_submission ?? true))
                    <livewire:review-submission-form />
                @endif
            </div>
        </div>
    </section>

    @if (($settings?->show_quick_contact ?? true) && ($settings?->enable_quick_contact ?? true))
    <section id="quick-contact" class="mx-auto max-w-6xl px-4 py-16">
        <div class="mb-6">
            <h2 class="text-3xl font-bold text-slate-900">{{ __('site.quick_contact_title') }}</h2>
            <p class="mt-2 text-slate-600">{{ __('site.quick_contact_subtitle') }}</p>
        </div>
        <livewire:contact-form :compact="true" />
    </section>
    @endif

    <section id="location" class="border-t border-slate-200 bg-white">
        <div class="mx-auto grid max-w-6xl gap-8 px-4 py-16 md:grid-cols-2">
            <div>
                <h2 class="mb-3 text-3xl font-bold text-slate-900">{{ __('site.location_title') }}</h2>
                <p class="mb-5 text-slate-600">{{ $settings?->address ?: __('site.location_fallback_address') }}</p>
                <a
                    href="https://www.google.com/maps/dir/?api=1&destination=33.5731,-7.5898"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                    {{ __('site.get_directions') }}
                </a>
            </div>
            <div class="overflow-hidden rounded-2xl border border-slate-200">
                <iframe
                    title="Clinic location"
                    src="https://www.google.com/maps?q=33.5731,-7.5898&z=14&output=embed"
                    class="h-80 w-full"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>
    </section>
</div>
