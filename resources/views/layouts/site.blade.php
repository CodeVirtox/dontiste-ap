<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $metaTitle ?? __('site.meta_title') }}</title>
    <meta name="description" content="{{ $metaDescription ?? __('site.meta_description') }}">
    @if (! app()->runningUnitTests())
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @livewireStyles
</head>
<body class="bg-slate-50 text-slate-800">
    @php
        $settings = settings();
        $clinicPhone = $settings?->whatsapp_number ?: $settings?->phone;
        $whatsAppNumber = null;

        if ($clinicPhone) {
            $whatsAppNumber = preg_replace('/[^0-9+]/', '', (string) $clinicPhone) ?: '';
            if (str_starts_with($whatsAppNumber, '+')) {
                $whatsAppNumber = ltrim($whatsAppNumber, '+');
            } elseif (str_starts_with($whatsAppNumber, '00')) {
                $whatsAppNumber = substr($whatsAppNumber, 2);
            } elseif (str_starts_with($whatsAppNumber, '0')) {
                $whatsAppNumber = '212'.ltrim($whatsAppNumber, '0');
            }
        }
    @endphp

    <header x-data="{ mobileMenuOpen: false }" class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-3 px-4 py-3 md:py-4">
            <a href="{{ route('home') }}" class="inline-flex min-w-0 items-center gap-3 font-semibold text-blue-700">
                @if ($settings?->site_logo)
                    <img src="{{ asset('storage/'.$settings->site_logo) }}" alt="Clinic Logo" class="h-10 w-10 object-contain">
                @else
                    <img src="{{ asset('images/logo.png') }}" alt="Clinic Logo" class="h-10 w-10 object-contain">
                @endif
                <span class="truncate">{{ $settings?->site_name ?: __('site.clinic_name') }}</span>
            </a>

            <nav class="hidden items-center gap-x-4 text-sm md:flex">
                <a href="{{ route('home') }}#services"
   class="rounded-md px-2 py-1 text-slate-900 transition hover:text-blue-700">
   {{ __('site.nav_services') }}
</a>

<a href="{{ route('home') }}#before_after"
   class="rounded-md px-2 py-1 text-slate-900 transition hover:text-blue-700">
   {{ __('site.nav_before_after') }}
</a>

<a href="{{ route('home') }}#reviews"
   class="rounded-md px-2 py-1 text-slate-900 transition hover:text-blue-700">
   {{ __('site.nav_reviews') }}
</a>
                <a href="{{ route('blog.index') }}" class="rounded-md px-2 py-1 transition hover:text-blue-700 {{ request()->routeIs('blog.*') ? 'text-blue-700' : 'text-slate-700' }}">{{ __('site.nav_blog') }}</a>
                <a href="{{ route('contact') }}" class="rounded-md px-2 py-1 transition hover:text-blue-700 {{ request()->routeIs('contact') ? 'text-blue-700' : 'text-slate-700' }}">{{ __('site.nav_contact') }}</a>
                <div class="inline-flex items-center rounded-full border border-slate-200 bg-slate-100 p-1 text-xs">
                    <a href="{{ route('locale.switch', 'fr') }}" class="rounded-full px-2 py-1 transition {{ app()->getLocale() === 'fr' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-600 hover:text-blue-700' }}">FR</a>
                    <a href="{{ route('locale.switch', 'en') }}" class="rounded-full px-2 py-1 transition {{ app()->getLocale() === 'en' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-600 hover:text-blue-700' }}">EN</a>
                    <a href="{{ route('locale.switch', 'ar') }}" class="rounded-full px-2 py-1 transition {{ app()->getLocale() === 'ar' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-600 hover:text-blue-700' }}">AR</a>
                </div>
            </nav>

            <button
                type="button"
                class="inline-flex items-center justify-center rounded-md border border-slate-200 bg-white p-2 text-slate-700 shadow-sm transition hover:bg-slate-50 md:hidden"
                @click="mobileMenuOpen = ! mobileMenuOpen"
                :aria-expanded="mobileMenuOpen.toString()"
                aria-controls="mobile-menu"
                aria-label="Toggle menu"
            >
                <svg x-show="!mobileMenuOpen" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M3 5h14a1 1 0 110 2H3a1 1 0 010-2zm0 4h14a1 1 0 110 2H3a1 1 0 010-2zm14 4H3a1 1 0 100 2h14a1 1 0 100-2z" clip-rule="evenodd" />
                </svg>
                <svg x-show="mobileMenuOpen" x-cloak xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd" />
                </svg>
            </button>
        </div>

        <div
            id="mobile-menu"
            x-show="mobileMenuOpen"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 -translate-y-1"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-1"
            x-cloak
            class="border-t border-slate-200 bg-white px-4 py-4 md:hidden"
        >
            <nav class="space-y-2 text-sm">
                <a @click="mobileMenuOpen = false"
   href="{{ route('home') }}#services"
   class="block rounded-lg px-3 py-2 font-medium text-slate-700 hover:bg-slate-50">
   {{ __('site.nav_services') }}
</a>

<a @click="mobileMenuOpen = false"
   href="{{ route('home') }}#before_after"
   class="block rounded-lg px-3 py-2 font-medium text-slate-700 hover:bg-slate-50">
   {{ __('site.nav_before_after') }}
</a>

<a @click="mobileMenuOpen = false"
   href="{{ route('home') }}#reviews"
   class="block rounded-lg px-3 py-2 font-medium text-slate-700 hover:bg-slate-50">
   {{ __('site.nav_reviews') }}
</a>
                <a @click="mobileMenuOpen = false" href="{{ route('blog.index') }}" class="block rounded-lg px-3 py-2 font-medium {{ request()->routeIs('blog.*') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">{{ __('site.nav_blog') }}</a>
                <a @click="mobileMenuOpen = false" href="{{ route('contact') }}" class="block rounded-lg px-3 py-2 font-medium {{ request()->routeIs('contact') ? 'bg-blue-50 text-blue-700' : 'text-slate-700 hover:bg-slate-50' }}">{{ __('site.nav_contact') }}</a>
            </nav>

            <div class="mt-4 flex items-center justify-center gap-x-2 rounded-full border border-slate-200 bg-slate-100 p-1 text-xs">
                <a href="{{ route('locale.switch', 'fr') }}" class="rounded-full px-3 py-1 transition {{ app()->getLocale() === 'fr' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-600 hover:text-blue-700' }}">FR</a>
                <a href="{{ route('locale.switch', 'en') }}" class="rounded-full px-3 py-1 transition {{ app()->getLocale() === 'en' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-600 hover:text-blue-700' }}">EN</a>
                <a href="{{ route('locale.switch', 'ar') }}" class="rounded-full px-3 py-1 transition {{ app()->getLocale() === 'ar' ? 'bg-white text-blue-700 shadow-sm' : 'text-slate-600 hover:text-blue-700' }}">AR</a>
            </div>
        </div>
    </header>

    <main>
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    <footer class="mt-16 border-t border-slate-200 bg-white">
        <div class="mx-auto grid max-w-6xl gap-6 px-4 py-8 text-sm text-slate-600 md:grid-cols-3">
            <div>
                <p class="font-semibold text-slate-900">{{ $settings?->site_name ?: __('site.clinic_name') }}</p>
                <p class="mt-2">{{ $settings?->short_address ?: $settings?->address }}</p>
                <p>{{ $settings?->phone }}</p>
            </div>
            <div class="flex items-start gap-3">
                @if ($settings?->facebook_url)
                    <a href="{{ $settings->facebook_url }}" target="_blank" rel="noopener noreferrer" class="rounded-full border border-slate-300 px-3 py-1 hover:border-blue-500 hover:text-blue-600">Facebook</a>
                @endif
                @if ($settings?->instagram_url)
                    <a href="{{ $settings->instagram_url }}" target="_blank" rel="noopener noreferrer" class="rounded-full border border-slate-300 px-3 py-1 hover:border-pink-500 hover:text-pink-600">Instagram</a>
                @endif
            </div>
            <p>&copy; {{ now()->year }} {{ $settings?->site_name ?: __('site.clinic_name') }}. {{ __('site.footer_rights') }}</p>
        </div>
    </footer>

    @if ($whatsAppNumber)
        <a
            href="https://wa.me/{{ $whatsAppNumber }}?text={{ urlencode(__('site.whatsapp_default_message')) }}"
            target="_blank"
            rel="noopener noreferrer"
            class="fixed bottom-5 right-5 z-50 inline-flex h-14 w-14 items-center justify-center rounded-full bg-emerald-500 text-white shadow-lg transition hover:scale-105 hover:bg-emerald-600"
            aria-label="WhatsApp"
        >
            <span class="text-2xl">W</span>
        </a>
    @endif

    @livewireScripts
</body>
</html>
