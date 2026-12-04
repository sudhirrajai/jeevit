@props([
    'slug',
    'service'
])

<div class="group bg-white rounded-2xl border border-slate-200/90 hover:border-blue-300 shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col justify-between hover:-translate-y-1 relative overflow-hidden" data-reveal>
    <!-- Top accent bar on hover -->
    <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-transparent via-transparent to-transparent group-hover:from-blue-600 group-hover:to-amber-500 transition-all duration-300 z-20"></div>

    <div>
        <!-- Service Image Banner with Category Badge & Overlapping Icon -->
        <div class="relative h-44 sm:h-48 w-full overflow-hidden bg-slate-900">
            <img src="{{ $service['image'] }}" 
                 alt="{{ $service['title'] }} Logistics Operations" 
                 class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700 filter brightness-95"
                 loading="lazy">
            <div class="absolute inset-0 bg-gradient-to-t from-[#081F3D]/80 via-[#081F3D]/20 to-transparent"></div>

            <!-- Top Right Category Badge -->
            <div class="absolute top-3.5 right-3.5 z-10">
                <span class="text-[11px] font-semibold tracking-wider uppercase text-white bg-slate-900/80 backdrop-blur-md border border-white/20 px-3 py-1 rounded-full shadow-sm">
                    {{ $service['badge'] ?? 'Logistics' }}
                </span>
            </div>

            <!-- Overlapping Icon Badge -->
            <div class="absolute -bottom-5 left-6 z-10 w-12 h-12 rounded-xl bg-white shadow-lg border border-slate-100 text-[#1261A0] group-hover:bg-[#081F3D] group-hover:text-amber-400 flex items-center justify-center transition-all duration-300">
                <svg class="w-6 h-6 transform group-hover:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    @if($service['icon'] === 'plane')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                    @elseif($service['icon'] === 'ship')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 17l2 4h12l2-4M3 13h18l-2-6H5l-2 6zM12 7V3"/>
                    @elseif($service['icon'] === 'truck')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10h10zm0 0h5l3 3v2h-8v-5z"/>
                    @elseif($service['icon'] === 'file-check')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    @elseif($service['icon'] === 'globe')
                        <circle cx="12" cy="12" r="10" stroke-width="2"/><path stroke-width="2" d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/>
                    @elseif($service['icon'] === 'warehouse')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M3 10l9-7 9 7v11H3V10zM9 21v-6a2 2 0 012-2h2a2 2 0 012 2v6"/>
                    @elseif($service['icon'] === 'box')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    @elseif($service['icon'] === 'arrow-left-right')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                    @elseif($service['icon'] === 'thermometer-snowflake')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v18M3 12h18m-4.5-7.5l-9 9m9 0l-9-9"/>
                    @else
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    @endif
                </svg>
            </div>
        </div>

        <!-- Content Area -->
        <div class="p-6 pt-8">
            <!-- Title -->
            <h3 class="text-xl font-bold text-[#081F3D] group-hover:text-[#1261A0] transition-colors font-heading mb-2.5">
                <a href="{{ route('services.show', $slug) }}" class="focus:outline-none">
                    {{ $service['title'] }}
                </a>
            </h3>

            <!-- Description -->
            <p class="text-sm text-slate-600 leading-relaxed line-clamp-3 mb-2">
                {{ $service['short_description'] }}
            </p>
        </div>
    </div>

    <!-- Footer Links -->
    <div class="px-6 pb-6 pt-4 border-t border-slate-100 flex items-center justify-between">
        <a href="{{ route('services.show', $slug) }}" 
           class="inline-flex items-center text-xs font-bold text-[#1261A0] group-hover:text-amber-600 uppercase tracking-wider transition-colors">
            <span>Explore Service</span>
            <svg class="w-4 h-4 ml-1.5 transform group-hover:translate-x-1.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3" />
            </svg>
        </a>

        <button type="button" 
                @click="$store.quoteModal.open('{{ $service['title'] }}')"
                class="text-xs text-slate-400 hover:text-[#081F3D] font-medium transition-colors"
                title="Get rate for {{ $service['title'] }}">
            Quote Rate
        </button>
    </div>
</div>
