@extends('layouts.app')

@section('title', 'Industries We Serve | Jeevit International Logistics')
@section('meta_description', 'Discover how Jeevit International supports diverse industries including pharmaceuticals, automotive, engineering, textiles, and food with specialized freight and logistics solutions.')

@section('content')

@include('components.breadcrumb', [
    'title' => 'Logistics Solutions Built for Diverse Industries',
    'subtitle' => 'Our logistics capabilities can support businesses across key manufacturing and trading sectors, addressing specific shipping constraints, product sensitivities, and customs protocols.',
    'badge' => 'Industry Capabilities',
    'items' => [
        ['label' => 'Industries']
    ],
    'bgImage' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1920&q=80'
])

<!-- Industries Overview Section -->
<section class="py-20 lg:py-28 bg-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Header Note -->
        <div class="text-center max-w-3xl mx-auto mb-16" data-reveal>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-[#1261A0] uppercase tracking-wider mb-3">
                Sector Understanding
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#081F3D] font-heading tracking-tight">
                Specialized Handling for Specific Cargo Demands
            </h2>
            <p class="mt-4 text-base sm:text-lg text-slate-600 leading-relaxed">
                Different commodities demand unique container specifications, ventilation parameters, route safety, and documentation scrutiny. Here is how our logistics capabilities assist businesses across major industries:
            </p>
        </div>

        <!-- 8 Detailed Industry Blocks -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($industries as $ind)
                <div class="bg-slate-50 rounded-3xl p-8 border border-slate-200/90 hover:border-blue-400 hover:bg-white hover:shadow-xl transition-all flex flex-col justify-between" data-reveal>
                    <div>
                        <!-- Header with Icon & Title -->
                        <div class="flex items-center gap-4 mb-5">
                            <div class="w-13 h-13 rounded-2xl bg-white shadow-sm border border-slate-100 text-[#1261A0] flex items-center justify-center shrink-0">
                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    @if($ind['icon'] === 'heart-pulse')
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                                    @elseif($ind['icon'] === 'car')
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 17a2 2 0 11-4 0 2 2 0 014 0zM9 17a2 2 0 11-4 0 2 2 0 014 0zM5 11l2-5h10l2 5M3 11h18v6H3v-6z"/>
                                    @elseif($ind['icon'] === 'cog')
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                    @elseif($ind['icon'] === 'flask')
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 4H9L8 4z"/>
                                    @elseif($ind['icon'] === 'scissors')
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.121 14.121L19 19m-7-7l7-7m-7 7l-2.879 2.879a3 3 0 11-4.242-4.242 3 3 0 014.242 0L12 12zm0 0L9.121 9.121a3 3 0 10-4.242 4.242 3 3 0 004.242 0L12 12z"/>
                                    @elseif($ind['icon'] === 'shopping-bag')
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                    @elseif($ind['icon'] === 'utensils')
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
                                    @else
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    @endif
                                </svg>
                            </div>
                            <div>
                                <h3 class="text-xl font-bold text-[#081F3D] font-heading">{{ $ind['title'] }}</h3>
                                <p class="text-xs text-slate-500">{{ $ind['short'] }}</p>
                            </div>
                        </div>

                        <!-- Logistics Focus Points -->
                        <div class="mt-4 pt-4 border-t border-slate-200/80">
                            <h4 class="text-xs font-bold text-[#081F3D] uppercase tracking-wider mb-3">Key Logistics Focus:</h4>
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                                @foreach($ind['points'] as $p)
                                    <div class="flex items-center gap-2 text-xs text-slate-700 bg-white p-2.5 rounded-lg border border-slate-200/60 shadow-xs">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 shrink-0"></span>
                                        <span>{{ $p }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Action -->
                    <div class="mt-6 pt-4 border-t border-slate-200/80 flex items-center justify-between">
                        <span class="text-[11px] text-slate-500">Customized logistics workflow</span>
                        <button type="button" 
                                @click="$store.quoteModal.open('{{ $ind['title'] }} Logistics')" 
                                class="text-xs font-bold text-[#1261A0] hover:text-amber-600 uppercase tracking-wider transition-colors inline-flex items-center gap-1">
                            <span>Request Sector Quote</span>
                            <span>→</span>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Compliance & Quality Assurance Note -->
<section class="py-16 bg-slate-900 text-white border-t border-slate-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-slate-800/80 rounded-3xl p-8 sm:p-12 border border-slate-700 flex flex-col md:flex-row items-center justify-between gap-8">
            <div class="space-y-3 max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Strict Operational Discipline</span>
                <h3 class="text-2xl font-bold font-heading">Compliant & Documented Execution</h3>
                <p class="text-sm text-slate-300 leading-relaxed font-light">
                    Every commercial sector has specific regulatory frameworks. We verify HS codes, certificates of origin, shipping bills, and statutory cargo filings with diligent attention to detail, preventing avoidable customs hurdles.
                </p>
            </div>
            <button type="button" 
                    @click="$store.quoteModal.open()" 
                    class="shrink-0 px-8 py-4 rounded-xl font-bold text-xs uppercase tracking-wider bg-amber-500 hover:bg-amber-400 text-slate-950 transition-all shadow-lg">
                Discuss Your Requirements
            </button>
        </div>
    </div>
</section>

@endsection
