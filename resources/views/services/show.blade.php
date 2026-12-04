@extends('layouts.app')

@section('title', $service['title'] . ' | Jeevit International Logistics')
@section('meta_description', $service['short_description'] . ' Reliable logistics and freight forwarding from Jeevit International Ahmedabad.')

@section('content')

@include('components.breadcrumb', [
    'title' => $service['title'],
    'subtitle' => $service['short_description'],
    'badge' => $service['badge'] ?? 'Logistics Service',
    'items' => [
        ['label' => 'Services', 'url' => route('services.index')],
        ['label' => $service['title']]
    ],
    'bgImage' => $service['image'] ?? 'https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1920&q=80'
])

<!-- Main Service Content Section -->
<section class="py-20 lg:py-24 bg-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
            
            <!-- Left Main Body (8 Cols) -->
            <div class="lg:col-span-8 space-y-12">
                <!-- Service Hero Image & Overview -->
                <div class="space-y-6" data-reveal>
                    <div class="rounded-3xl overflow-hidden shadow-xl aspect-[16/9] border border-slate-100">
                        <img src="{{ $service['image'] }}" 
                             alt="{{ $service['title'] }} operations by Jeevit International" 
                             class="w-full h-full object-cover">
                    </div>

                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#081F3D] font-heading leading-tight">
                        {{ $service['hero_title'] ?? ('Professional ' . $service['title'] . ' Services') }}
                    </h2>

                    <p class="text-base text-slate-600 leading-relaxed">
                        {{ $service['overview'] }}
                    </p>
                </div>

                <!-- Key Benefits / Features -->
                <div class="space-y-6" data-reveal>
                    <h3 class="text-xl font-bold text-[#081F3D] font-heading flex items-center gap-2.5">
                        <span class="w-2.5 h-6 bg-amber-500 rounded-full"></span>
                        <span>Key Service Benefits</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($service['features'] as $feature)
                            <div class="p-4 rounded-xl bg-slate-50 border border-slate-200/80 flex items-start gap-3">
                                <div class="w-6 h-6 rounded-md bg-blue-100 text-[#1261A0] flex items-center justify-center shrink-0 mt-0.5 font-bold text-xs">✓</div>
                                <span class="text-sm font-medium text-slate-700 leading-relaxed">{{ $feature }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Capabilities -->
                <div class="space-y-6" data-reveal>
                    <h3 class="text-xl font-bold text-[#081F3D] font-heading flex items-center gap-2.5">
                        <span class="w-2.5 h-6 bg-[#1261A0] rounded-full"></span>
                        <span>Operational Capabilities</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach($service['capabilities'] as $capability)
                            <div class="p-4 rounded-xl bg-white border border-slate-200/90 shadow-sm flex items-center gap-3">
                                <span class="w-2 h-2 rounded-full bg-amber-500 shrink-0"></span>
                                <span class="text-sm font-semibold text-[#081F3D]">{{ $capability }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Process Workflow (01 to 04) -->
                <div class="space-y-6" data-reveal>
                    <h3 class="text-xl font-bold text-[#081F3D] font-heading flex items-center gap-2.5">
                        <span class="w-2.5 h-6 bg-amber-500 rounded-full"></span>
                        <span>Execution Process</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @foreach($service['process'] as $step)
                            <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 hover:border-blue-400 transition-all flex flex-col justify-between">
                                <div>
                                    <span class="text-2xl font-extrabold text-[#1261A0] font-heading block mb-2">{{ $step['step'] }}</span>
                                    <h4 class="text-base font-bold text-[#081F3D] mb-1.5">{{ $step['title'] }}</h4>
                                    <p class="text-xs text-slate-600 leading-relaxed">{{ $step['desc'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Why Choose Jeevit International for this service -->
                <div class="p-8 rounded-3xl bg-[#081F3D] text-white space-y-4" data-reveal>
                    <span class="text-xs font-bold text-amber-400 uppercase tracking-wider block">The Jeevit Advantage</span>
                    <h3 class="text-2xl font-bold font-heading">Why Choose Jeevit International for {{ $service['title'] }}?</h3>
                    <p class="text-sm text-slate-300 leading-relaxed font-light">
                        {{ $service['why_us'] }}
                    </p>
                    <div class="pt-2">
                        <button type="button" 
                                @click="$store.quoteModal.open('{{ $service['title'] }}')" 
                                class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-amber-500 hover:bg-amber-400 text-slate-950 transition-all shadow-md">
                            <span>Request Rate For {{ $service['title'] }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                        </button>
                    </div>
                </div>

                <!-- Related Services -->
                @if(count($relatedServices) > 0)
                    <div class="space-y-6 pt-6 border-t border-slate-200/80" data-reveal>
                        <h3 class="text-xl font-bold text-[#081F3D] font-heading">Complementary Logistics Solutions</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                            @foreach($relatedServices as $rSlug => $rData)
                                <a href="{{ route('services.show', $rSlug) }}" class="group p-5 rounded-2xl bg-slate-50 border border-slate-200/80 hover:border-blue-400 hover:bg-white hover:shadow-md transition-all flex flex-col justify-between">
                                    <div>
                                        <span class="text-[10px] font-bold text-amber-600 uppercase tracking-wider block mb-1">{{ $rData['badge'] }}</span>
                                        <h4 class="text-sm font-bold text-[#081F3D] group-hover:text-[#1261A0] transition-colors mb-2">{{ $rData['title'] }}</h4>
                                        <p class="text-xs text-slate-500 line-clamp-2 leading-relaxed">{{ $rData['short_description'] }}</p>
                                    </div>
                                    <span class="text-xs font-bold text-[#1261A0] group-hover:text-amber-600 mt-4 inline-flex items-center gap-1">Learn More →</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Right Sticky Sidebar (4 Cols) -->
            <div class="lg:col-span-4 space-y-8 lg:sticky lg:top-24" data-reveal data-reveal-delay="100">
                <!-- Quote Request Card with Pre-selected Service -->
                <div class="bg-white rounded-3xl p-6 sm:p-7 shadow-xl border border-slate-200/90 text-slate-900">
                    <div class="border-b border-slate-100 pb-4 mb-5">
                        <span class="text-[11px] font-bold text-amber-600 uppercase tracking-wider">Fast Quotation</span>
                        <h3 class="text-xl font-bold text-[#081F3D] font-heading">Inquire for {{ $service['title'] }}</h3>
                        <p class="text-xs text-slate-500 mt-1">Get custom rates tailored to your origin, destination, and volume.</p>
                    </div>

                    @include('components.quote-form', [
                        'formId' => 'service-sidebar-quote-form',
                        'defaultService' => $service['title'],
                        'isModal' => false
                    ])
                </div>

                <!-- Fast Contact Help Card -->
                <div class="bg-slate-900 text-white rounded-3xl p-6 sm:p-7 border border-slate-800 space-y-4">
                    <span class="text-xs font-bold text-amber-400 uppercase tracking-wider block">Immediate Assistance</span>
                    <h4 class="text-lg font-bold font-heading">Need Urgent Cargo Clearance or Dispatch?</h4>
                    <p class="text-xs text-slate-300 leading-relaxed font-light">
                        Contact our Ahmedabad operational coordinators directly for immediate status updates and vessel space planning.
                    </p>

                    <div class="space-y-2.5 pt-1 text-xs">
                        <a href="tel:{{ config('jeevit.phones.primary_clean') }}" class="flex items-center gap-2.5 text-white hover:text-amber-400 transition-colors">
                            <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            <span>{{ config('jeevit.phones.primary') }}</span>
                        </a>

                        <a href="mailto:{{ config('jeevit.emails.info') }}" class="flex items-center gap-2.5 text-slate-300 hover:text-amber-400 transition-colors">
                            <svg class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                            <span>{{ config('jeevit.emails.info') }}</span>
                        </a>
                    </div>
                </div>

                <!-- All Services Quick Menu -->
                <div class="bg-white rounded-3xl p-6 border border-slate-200/90 shadow-sm space-y-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-2">Other Services</h4>
                    <div class="space-y-1">
                        @foreach(config('jeevit.services') as $menuSlug => $menuSrv)
                            <a href="{{ route('services.show', $menuSlug) }}" 
                               class="flex items-center justify-between px-3 py-2 rounded-lg text-xs font-medium {{ $menuSlug === $slug ? 'bg-blue-50 text-[#1261A0] font-bold' : 'text-slate-600 hover:bg-slate-50 hover:text-[#081F3D]' }}">
                                <span>{{ $menuSrv['title'] }}</span>
                                <span class="text-slate-400">›</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
