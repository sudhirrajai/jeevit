@props([
    'title',
    'subtitle' => null,
    'badge' => null,
    'items' => [],
    'bgImage' => 'https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1920&q=80'
])

<section class="relative bg-[#081F3D] text-white py-16 sm:py-20 overflow-hidden border-b border-slate-800">
    <!-- Background Image with Dark Blue Overlay -->
    <div class="absolute inset-0 z-0">
        <img src="{{ $bgImage }}" 
             alt="{{ $title }}" 
             class="w-full h-full object-cover opacity-20 filter brightness-75">
        <div class="absolute inset-0 bg-gradient-to-r from-[#040F1F] via-[#081F3D]/95 to-[#0D335D]/90"></div>
        <div class="absolute inset-0 bg-dot-pattern-dark opacity-30"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb links -->
        <nav class="flex items-center space-x-2 text-xs font-medium text-slate-300 mb-4" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:text-amber-400 transition-colors flex items-center gap-1">
                <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Home</span>
            </a>

            @foreach($items as $crumb)
                <span class="text-slate-500">/</span>
                @if(isset($crumb['url']) && !$loop->last)
                    <a href="{{ $crumb['url'] }}" class="hover:text-amber-400 transition-colors">
                        {{ $crumb['label'] }}
                    </a>
                @else
                    <span class="text-amber-400 font-semibold" aria-current="page">
                        {{ $crumb['label'] }}
                    </span>
                @endif
            @endforeach
        </nav>

        <!-- Main Title & Subtitle -->
        <div class="max-w-3xl" data-reveal>
            @if($badge)
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-500/15 text-amber-400 border border-amber-500/30 mb-3 tracking-wider uppercase">
                    {{ $badge }}
                </span>
            @endif

            <h1 class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight text-white font-heading leading-tight">
                {{ $title }}
            </h1>

            @if($subtitle)
                <p class="mt-4 text-base sm:text-lg text-slate-300 leading-relaxed font-light">
                    {{ $subtitle }}
                </p>
            @endif
        </div>
    </div>
</section>
