@extends('layouts.app')

@section('title', 'Logistics & Freight Forwarding Services | Jeevit International')
@section('meta_description', 'Explore comprehensive logistics services by Jeevit International: Air Freight, Ocean Freight, Customs Clearance, Warehousing, Project Cargo, and Door-to-Door Delivery.')

@section('content')

@include('components.breadcrumb', [
    'title' => 'Integrated Freight & Logistics Solutions',
    'subtitle' => 'From international sea and air cargo to domestic port haulage and customs brokerage, discover our comprehensive end-to-end logistics solutions.',
    'badge' => 'Our Core Services',
    'items' => [
        ['label' => 'Services']
    ],
    'bgImage' => 'https://images.unsplash.com/photo-1518241353330-0f7941c2d9b5?auto=format&fit=crop&w=1920&q=80'
])

<!-- Services Catalog Grid -->
<section class="py-20 lg:py-28 bg-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Subheading -->
        <div class="text-center max-w-3xl mx-auto mb-16" data-reveal>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 uppercase tracking-wider mb-3">
                Tailored Solutions
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#081F3D] font-heading tracking-tight">
                Designed for Reliable Cargo Movement
            </h2>
            <p class="mt-4 text-base sm:text-lg text-slate-600 leading-relaxed">
                Choose a specialized service below to review key benefits, capabilities, operational processes, and rate quotations.
            </p>
        </div>

        <!-- Grid of Services (10 Cards) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($services as $sSlug => $sData)
                @include('components.service-card', [
                    'slug' => $sSlug,
                    'service' => $sData
                ])
            @endforeach
        </div>
    </div>
</section>

<!-- Multimodal Logistics Advantage Banner -->
<section class="py-16 bg-slate-50 border-t border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-[#081F3D] to-[#1261A0] text-white rounded-3xl p-8 sm:p-12 shadow-xl flex flex-col lg:flex-row items-center justify-between gap-8">
            <div class="max-w-2xl space-y-3">
                <span class="text-xs font-bold uppercase tracking-widest text-amber-400">Custom Logistics Plan</span>
                <h3 class="text-2xl sm:text-3xl font-extrabold font-heading">Need a Multimodal Logistics Solution?</h3>
                <p class="text-sm text-slate-200 leading-relaxed font-light">
                    Have complex cargo requirements involving container haulage, customs documentation, and international ocean transit? Our coordinators can build a unified shipping schedule.
                </p>
            </div>
            <div class="shrink-0 flex flex-col sm:flex-row gap-4 w-full lg:w-auto">
                <button type="button" 
                        @click="$store.quoteModal.open()" 
                        class="px-8 py-4 rounded-xl font-bold text-xs uppercase tracking-wider bg-amber-500 hover:bg-amber-400 text-slate-950 transition-all text-center shadow-lg">
                    Request a Quote
                </button>
                <a href="{{ route('contact') }}" class="px-8 py-4 rounded-xl font-semibold text-xs uppercase tracking-wider bg-white/10 hover:bg-white/20 text-white border border-white/20 transition-all text-center">
                    Talk to an Expert
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
