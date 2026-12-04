<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    
    <!-- Dynamic SEO Meta -->
    <title>@yield('title', 'Jeevit International | Freight Forwarding & Logistics Services Ahmedabad')</title>
    <meta name="description" content="@yield('meta_description', 'Jeevit International provides reliable freight forwarding, air & ocean cargo, road transport, customs clearance, and import-export logistics from Ahmedabad, India.')">
    <meta name="keywords" content="@yield('meta_keywords', 'freight forwarding Ahmedabad, international logistics Gujarat, customs clearance Mundra, ocean freight India, air cargo logistics, cold chain shipping, project cargo Ahmedabad, Jeevit International')">
    <meta name="robots" content="@yield('meta_robots', 'index, follow')">
    <link rel="canonical" href="@yield('canonical_url', url()->current())">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:url" content="@yield('canonical_url', url()->current())">
    <meta property="og:title" content="@yield('title', 'Jeevit International | Freight Forwarding & Logistics Services Ahmedabad')">
    <meta property="og:description" content="@yield('meta_description', 'Reliable freight forwarding and international logistics solutions connecting India with global commercial markets.')">
    <meta property="og:image" content="@yield('og_image', asset('images/jeevit_logo.jpg'))">
    <meta property="og:site_name" content="Jeevit International">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="@yield('canonical_url', url()->current())">
    <meta name="twitter:title" content="@yield('title', 'Jeevit International | Freight Forwarding & Logistics Services Ahmedabad')">
    <meta name="twitter:description" content="@yield('meta_description', 'Reliable freight forwarding and international logistics solutions connecting India with global commercial markets.')">
    <meta name="twitter:image" content="@yield('og_image', asset('images/jeevit_logo.jpg'))">

    <!-- Preconnect Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" type="image/jpeg" href="{{ asset('images/jeevit_logo.jpg') }}">

    <!-- Structured Data JSON-LD for Organization / Local Logistics Business -->
    <script type="application/ld+json">
    {
      "{{ '@context' }}": "https://schema.org",
      "{{ '@type' }}": "LocalBusiness",
      "name": "Jeevit International",
      "image": "{{ asset('images/og-jeevit-logistics.jpg') }}",
      "{{ '@id' }}": "{{ url('/') }}",
      "url": "{{ url('/') }}",
      "telephone": "{{ config('jeevit.phones.primary') }}",
      "email": "{{ config('jeevit.emails.info') }}",
      "priceRange": "$$",
      "address": {
        "{{ '@type' }}": "PostalAddress",
        "streetAddress": "{{ config('jeevit.address.building') }}, {{ config('jeevit.address.landmark') }}, {{ config('jeevit.address.road') }}, {{ config('jeevit.address.area') }}",
        "addressLocality": "{{ config('jeevit.address.city') }}",
        "addressRegion": "{{ config('jeevit.address.state') }}",
        "postalCode": "{{ config('jeevit.address.pincode') }}",
        "addressCountry": "IN"
      },
      "geo": {
        "{{ '@type' }}": "GeoCoordinates",
        "latitude": 23.097064,
        "longitude": 72.536968
      },
      "openingHoursSpecification": {
        "{{ '@type' }}": "OpeningHoursSpecification",
        "dayOfWeek": [
          "Monday",
          "Tuesday",
          "Wednesday",
          "Thursday",
          "Friday",
          "Saturday"
        ],
        "opens": "09:00",
        "closes": "18:30"
      },
      "areaServed": [
        "Ahmedabad",
        "Gujarat",
        "India",
        "Global"
      ],
      "sameAs": [
        "{{ config('jeevit.social.linkedin') }}"
      ]
    }
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="bg-white text-slate-800 antialiased font-sans flex flex-col min-h-screen selection:bg-amber-500 selection:text-white">

    <!-- Top Bar & Main Header Navigation -->
    @include('components.header')

    <!-- Global Toast / Alert Notifications -->
    @if(session('success'))
        <div x-data="{ show: true }" x-show="show" x-transition.duration.300ms class="fixed top-24 right-4 z-50 max-w-md bg-emerald-900/95 text-white px-5 py-4 rounded-xl shadow-2xl border border-emerald-500/30 flex items-start space-x-3 backdrop-blur-md">
            <svg class="w-6 h-6 text-emerald-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="flex-1">
                <h4 class="font-semibold text-sm text-emerald-200">Enquiry Received</h4>
                <p class="text-xs text-emerald-50 mt-0.5 leading-relaxed">{{ session('success') }}</p>
            </div>
            <button @click="show = false" class="text-emerald-300 hover:text-white transition-colors" aria-label="Close notification">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    @if(session('quote_success'))
        <div x-data="{ show: true }" x-show="show" x-transition.duration.300ms class="fixed top-24 right-4 z-50 max-w-md bg-[#081F3D]/95 text-white px-5 py-4 rounded-xl shadow-2xl border border-amber-500/40 flex items-start space-x-3 backdrop-blur-md">
            <div class="w-7 h-7 rounded-full bg-amber-500 text-slate-900 flex items-center justify-center shrink-0 font-bold text-xs mt-0.5">✓</div>
            <div class="flex-1">
                <h4 class="font-semibold text-sm text-amber-400">Quote Request Submitted</h4>
                <p class="text-xs text-slate-200 mt-0.5 leading-relaxed">{{ session('quote_success') }}</p>
            </div>
            <button @click="show = false" class="text-slate-400 hover:text-white transition-colors" aria-label="Close notification">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div x-data="{ show: true }" x-show="show" x-transition.duration.300ms class="fixed top-24 right-4 z-50 max-w-md bg-rose-900/95 text-white px-5 py-4 rounded-xl shadow-2xl border border-rose-500/30 flex items-start space-x-3 backdrop-blur-md">
            <svg class="w-6 h-6 text-rose-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
            </svg>
            <div class="flex-1">
                <h4 class="font-semibold text-sm text-rose-200">Submission Error</h4>
                <p class="text-xs text-rose-100 mt-0.5 leading-relaxed">{{ session('error') }}</p>
            </div>
            <button @click="show = false" class="text-rose-300 hover:text-white transition-colors" aria-label="Close notification">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            </button>
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-grow">
        @yield('content')
    </main>

    <!-- Global Quote Modal Component -->
    @include('components.quote-modal')

    <!-- Floating Action Buttons (WhatsApp & Quick Call) -->
    @include('components.floating-actions')

    <!-- Footer -->
    @include('components.footer')

    @stack('scripts')
</body>
</html>
