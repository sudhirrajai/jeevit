@extends('layouts.app')

@section('title', 'Jeevit International | Freight Forwarding & Logistics Services Ahmedabad')
@section('meta_description', 'Jeevit International delivers reliable freight forwarding, air & ocean freight, container transport, customs clearance, and import-export solutions from Ahmedabad, India.')

@section('content')

<!-- ==========================================
     SECTION 1: HERO (WITH AIRPLANE & TRANSPORT TRUCK BACKGROUND SLIDER)
     ========================================== -->
<section class="relative min-h-[92vh] lg:min-h-[94vh] flex items-center bg-[#040F1F] text-white overflow-hidden"
         x-data="{
             currentSlide: 0,
             slides: [
                 {
                     title: 'International Air Cargo Freighter',
                     tag: 'Air Cargo Airplane',
                     icon: 'plane',
                     image: 'https://images.unsplash.com/photo-1542296332-2e4473faf563?auto=format&fit=crop&w=2000&q=85'
                 },
                 {
                     title: 'Pan-India Surface & Container Haulage Fleet',
                     tag: 'Transport Trucks',
                     icon: 'truck',
                     image: 'https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=2000&q=85'
                 },
                 {
                     title: 'Jeevit Reefer Transportation Fleet',
                     tag: 'Reefer Fleet',
                     icon: 'truck',
                     image: '{{ asset('images/truck2.jpeg') }}'
                 },
                 {
                     title: 'Express Reefer Pickup & Last-Mile Fleet',
                     tag: 'Cold Chain Pickup',
                     icon: 'truck',
                     image: '{{ asset('images/truck1.jpeg') }}'
                 },
                 {
                     title: 'Highway Transport Trucks & ICD Feeder Fleet',
                     tag: 'Logistics Fleet',
                     icon: 'truck',
                     image: 'https://images.unsplash.com/photo-1519003722824-194d4455a60c?auto=format&fit=crop&w=2000&q=85'
                 },
                 {
                     title: 'Deep-Sea Ocean Freight & Container Ships',
                     tag: 'Ocean Freight',
                     icon: 'ship',
                     image: 'https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=2000&q=85'
                 }
             ],
             timer: null,
             init() {
                 this.startTimer();
             },
             startTimer() {
                 clearInterval(this.timer);
                 this.timer = setInterval(() => {
                     this.next();
                 }, 5500);
             },
             next() {
                 this.currentSlide = (this.currentSlide + 1) % this.slides.length;
             },
             prev() {
                 this.currentSlide = (this.currentSlide - 1 + this.slides.length) % this.slides.length;
             },
             goTo(index) {
                 this.currentSlide = index;
                 this.startTimer();
             }
         }">

    <!-- Cinematic Background Image Slider with Airplanes, Transport Trucks & Ships -->
    <div class="absolute inset-0 z-0 select-none">
        <template x-for="(slide, index) in slides" :key="index">
            <div class="absolute inset-0 transition-opacity duration-1000 ease-in-out"
                 :class="{ 'opacity-100 z-10': currentSlide === index, 'opacity-0 z-0 pointer-events-none': currentSlide !== index }">
                <img :src="slide.image" 
                     :alt="slide.title" 
                     class="w-full h-full object-cover filter brightness-[0.92] contrast-[1.05] transform transition-transform duration-[7000ms] ease-out will-change-transform"
                     :class="{ 'scale-110': currentSlide === index, 'scale-100': currentSlide !== index }"
                     loading="eager">
            </div>
        </template>

        <!-- Linear Gradient Overlays: Clear Background Image Visibility with High Text Legibility -->
        <div class="absolute inset-0 z-20 bg-gradient-to-r from-[#040F1F]/90 via-[#040F1F]/50 to-transparent"></div>
        <div class="absolute inset-0 z-20 bg-gradient-to-t from-[#040F1F]/85 via-transparent to-[#040F1F]/30"></div>
    </div>

    <div class="relative z-30 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28 w-full">
        <div class="max-w-3xl space-y-7" data-reveal>
            <!-- Trust Badge -->
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-slate-900/80 border border-amber-500/30 text-amber-400 text-xs font-semibold uppercase tracking-wider backdrop-blur-md">
                <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
                <span>Delivering Trust Everytime</span>
            </div>

            <!-- Main Headline -->
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight font-heading leading-[1.1] text-white drop-shadow-md">
                Moving Your Business <br class="hidden sm:inline">
                <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 via-amber-300 to-sky-300">
                    Beyond Borders
                </span>
            </h1>

            <!-- Supporting Headline -->
            <p class="text-lg sm:text-xl font-medium text-slate-200 drop-shadow-sm">
                Reliable Logistics. Global Connections. Seamless Delivery.
            </p>

            <!-- Shortened Description -->
            <p class="text-base sm:text-lg text-slate-200/95 leading-relaxed max-w-2xl font-normal drop-shadow-sm">
                Dependable multi-modal freight forwarding across air, sea, and land networks worldwide.
            </p>

            <!-- Hero CTAs -->
            <div class="pt-2 flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                <button type="button" 
                        @click="$store.quoteModal.open()" 
                        class="px-8 py-4 rounded-xl font-bold text-sm tracking-wide uppercase bg-gradient-to-r from-amber-500 to-amber-600 text-slate-950 hover:from-amber-400 hover:to-amber-500 shadow-xl hover:shadow-amber-500/25 active:scale-95 transition-all text-center flex items-center justify-center gap-2 group">
                    <span>Request a Quote</span>
                    <svg class="w-4 h-4 group-hover:translate-x-1 transition-transform text-slate-950" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                    </svg>
                </button>

                <a href="{{ route('services.index') }}" 
                   class="px-8 py-4 rounded-xl font-semibold text-sm tracking-wide bg-slate-900/80 hover:bg-slate-800 text-white border border-slate-700/80 hover:border-slate-500 transition-all text-center backdrop-blur-sm flex items-center justify-center gap-2">
                    <span>Explore Services</span>
                    <svg class="w-4 h-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </a>
            </div>

            <!-- Strategic Quick Trust Indicators -->
            <div class="pt-6 border-t border-white/15 grid grid-cols-3 gap-6 max-w-xl text-slate-200">
                <div>
                    <div class="text-xl sm:text-2xl font-bold text-white font-heading">Multi-Modal</div>
                    <div class="text-xs sm:text-sm text-slate-300">Air, Ocean & Surface</div>
                </div>
                <div>
                    <div class="text-xl sm:text-2xl font-bold text-white font-heading">Port Ready</div>
                    <div class="text-xs sm:text-sm text-slate-300">Mundra, Nhava & ICDs</div>
                </div>
                <div>
                    <div class="text-xl sm:text-2xl font-bold text-white font-heading">Customs</div>
                    <div class="text-xs sm:text-sm text-slate-300">End-to-End Clearance</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Elegant Minimal Slide Indicator Bars (Auto-Sliding) -->
    <div class="absolute bottom-8 right-8 z-30 hidden sm:flex items-center gap-2 bg-slate-950/50 backdrop-blur-md px-3.5 py-2 rounded-full border border-white/10">
        <template x-for="(slide, idx) in slides" :key="idx">
            <button type="button" 
                    @click="goTo(idx)" 
                    class="h-1.5 rounded-full transition-all duration-300"
                    :class="currentSlide === idx ? 'w-7 bg-amber-400' : 'w-2 bg-white/40 hover:bg-white/70'"
                    :aria-label="'Go to slide ' + (idx + 1)">
            </button>
        </template>
    </div>

    <!-- Bottom Wave Decorator -->
    <div class="absolute bottom-0 left-0 right-0 h-6 bg-gradient-to-t from-slate-50 to-transparent pointer-events-none z-30"></div>
</section>


<!-- ==========================================
     SECTION 2: ABOUT PREVIEW (WHO WE ARE)
     ========================================== -->
<section class="py-20 lg:py-28 bg-slate-50 relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            <!-- Left Image Composition (5 Cols) -->
            <div class="lg:col-span-5 relative" data-reveal>
                <div class="relative rounded-3xl overflow-hidden shadow-2xl border-4 border-white aspect-[4/3] sm:aspect-[1/1]">
                    <img src="https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&w=1000&q=80" 
                         alt="Logistics team and container terminal operations" 
                         class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#081F3D]/80 via-transparent to-transparent"></div>
                    
                    <!-- Bottom Overlay Tag -->
                    <div class="absolute bottom-6 left-6 right-6 text-white">
                        <span class="text-xs font-semibold uppercase tracking-wider text-amber-400">Headquartered in Ahmedabad</span>
                        <h4 class="text-base font-bold font-heading">Operational Agility Across Key Indian Corridors</h4>
                    </div>
                </div>

                <!-- Overlapping Secondary Air Cargo Image -->
                <div class="hidden sm:block absolute -bottom-8 -right-6 w-48 h-40 rounded-2xl overflow-hidden shadow-2xl border-4 border-white z-10 group">
                    <img src="https://images.unsplash.com/photo-1542296332-2e4473faf563?auto=format&fit=crop&w=600&q=80" 
                         alt="Air Cargo Freight Loading" 
                         class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700 filter brightness-95">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                    <div class="absolute bottom-2.5 left-3 right-3 text-white">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-amber-400 block">Air & Sea Cargo</span>
                        <span class="text-[11px] font-bold leading-tight block">Direct Hub Linkages</span>
                    </div>
                </div>

                <!-- Floating Qualitative Experience Badge -->
                <div class="absolute -top-5 -left-4 sm:-left-6 bg-[#081F3D] text-white p-4 rounded-2xl shadow-xl border border-slate-700 z-10 max-w-[210px]">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl bg-amber-500 text-slate-950 flex items-center justify-center font-bold text-base shrink-0">
                            ★
                        </div>
                        <div>
                            <div class="text-[11px] font-bold text-amber-400 uppercase tracking-wider">End-to-End</div>
                            <div class="text-[11px] text-slate-300 leading-tight">Gujarat Maritime & Air Logistics</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Content (7 Cols) -->
            <div class="lg:col-span-7 space-y-6" data-reveal data-reveal-delay="100">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-100/70 text-[#1261A0] text-xs font-bold uppercase tracking-wider">
                    <span>WHO WE ARE</span>
                </div>

                <h2 class="text-3xl sm:text-4xl lg:text-4xl font-extrabold text-[#081F3D] font-heading leading-tight">
                    Connecting Businesses Through Smarter Logistics
                </h2>

                <p class="text-base text-slate-600 leading-relaxed">
                    At <strong>Jeevit International</strong>, we believe modern logistics should be responsive, transparent, and built entirely around our clients’ operational rhythms. Based in Ahmedabad, Gujarat, we coordinate freight across air, ocean, and surface networks to deliver reliable cargo solutions for exporters, importers, and manufacturers.
                </p>

                <p class="text-base text-slate-600 leading-relaxed">
                    Whether navigating complex customs compliance at Indian seaports or expediting time-sensitive cargo via international air corridors, our team provides personalized coordination to ensure your consignments arrive safely and punctually.
                </p>

                <!-- Core Pillars List -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                    <div class="flex items-start gap-3 p-3 rounded-xl bg-white border border-slate-200/80 shadow-sm">
                        <div class="w-7 h-7 rounded-lg bg-blue-50 text-[#1261A0] flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-[#081F3D]">Global Logistics Network</h4>
                            <p class="text-xs text-slate-500 mt-0.5">Reliable partnerships across worldwide trade routes.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-3 rounded-xl bg-white border border-slate-200/80 shadow-sm">
                        <div class="w-7 h-7 rounded-lg bg-blue-50 text-[#1261A0] flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-[#081F3D]">Reliable Transportation</h4>
                            <p class="text-xs text-slate-500 mt-0.5">Pan-India surface haulage and port connectivity.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-3 rounded-xl bg-white border border-slate-200/80 shadow-sm">
                        <div class="w-7 h-7 rounded-lg bg-blue-50 text-[#1261A0] flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-[#081F3D]">Experienced Coordination</h4>
                            <p class="text-xs text-slate-500 mt-0.5">Clear guidance on documentation and customs.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3 p-3 rounded-xl bg-white border border-slate-200/80 shadow-sm">
                        <div class="w-7 h-7 rounded-lg bg-blue-50 text-[#1261A0] flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
                        </div>
                        <div>
                            <h4 class="text-sm font-bold text-[#081F3D]">End-to-End Support</h4>
                            <p class="text-xs text-slate-500 mt-0.5">Single-point communication from pickup to delivery.</p>
                        </div>
                    </div>
                </div>

                <div class="pt-4 flex items-center gap-4">
                    <a href="{{ route('about') }}" 
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl font-bold text-xs tracking-wider uppercase bg-[#081F3D] hover:bg-[#1261A0] text-white shadow-md hover:shadow-lg transition-all">
                        <span>Discover Jeevit International</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </a>

                    <a href="{{ route('contact') }}" class="text-xs font-bold text-[#1261A0] hover:text-amber-600 uppercase tracking-wider transition-colors">
                        Speak With a Coordinator →
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ==========================================
     SECTION 3: OUR SERVICES
     ========================================== -->
<section class="py-20 lg:py-28 bg-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-16" data-reveal>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 uppercase tracking-wider mb-3">
                Comprehensive Logistics Portfolio
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#081F3D] font-heading tracking-tight">
                Solutions That Move Your Business Forward
            </h2>
            <p class="mt-4 text-base sm:text-lg text-slate-600 leading-relaxed">
                From single shipments to integrated multimodal supply chains, explore our core freight and customs forwarding solutions.
            </p>
        </div>

        <!-- Service Cards Grid (10 Cards) -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($services as $sSlug => $sData)
                @include('components.service-card', [
                    'slug' => $sSlug,
                    'service' => $sData
                ])
            @endforeach
        </div>

        <!-- Bottom CTA -->
        <div class="mt-16 text-center pt-8 border-t border-slate-100">
            <p class="text-sm text-slate-600 mb-4">
                Need a customized combination of ocean, air, and customs brokerage services?
            </p>
            <button type="button" 
                    @click="$store.quoteModal.open()" 
                    class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-amber-500 hover:bg-amber-400 text-slate-950 shadow-md transition-all">
                <span>Request Custom Logistics Quote</span>
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
            </button>
        </div>
    </div>
</section>


<!-- ==========================================
     SECTION 3B: STRATEGIC GATEWAYS & PORT CONNECTIVITY
     ========================================== -->
<section class="py-20 lg:py-28 bg-[#040F1F] text-white relative overflow-hidden border-t border-slate-800">
    <!-- Ambient Background Accents -->
    <div class="absolute inset-0 bg-dot-pattern-dark opacity-20"></div>
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-[#1261A0]/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-16" data-reveal>
            <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold bg-amber-500/20 text-amber-400 border border-amber-500/30 uppercase tracking-wider mb-3">
                Strategic Western India Corridors
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white font-heading tracking-tight">
                Direct Connectivity to India's Premier Gateways
            </h2>
            <p class="mt-4 text-base sm:text-lg text-slate-300 leading-relaxed font-light">
                Headquartered in Ahmedabad, Jeevit International provides rapid dispatch access to key maritime deep-sea terminals, inland container depots, and international air cargo complexes across Gujarat and Western India.
            </p>
        </div>

        <!-- 4 Grid Gateway Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($gateways as $gw)
                <div class="bg-slate-900/90 rounded-2xl border border-slate-800 hover:border-amber-500/60 transition-all duration-300 overflow-hidden group shadow-xl flex flex-col justify-between" data-reveal>
                    <div>
                        <!-- Gateway Image Banner -->
                        <div class="relative h-60 w-full overflow-hidden">
                            <img src="{{ $gw['image'] }}" 
                                 alt="{{ $gw['name'] }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 filter brightness-95"
                                 loading="lazy">
                            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/40 to-transparent"></div>
                            
                            <div class="absolute top-4 left-4">
                                <span class="text-[11px] font-bold text-amber-400 bg-slate-950/85 backdrop-blur-md border border-amber-500/30 px-3 py-1 rounded-full uppercase tracking-wider shadow-sm">
                                    {{ $gw['type'] }}
                                </span>
                            </div>

                            <div class="absolute bottom-4 left-4 right-4">
                                <span class="text-xs text-slate-300 block mb-1 font-medium">{{ $gw['state'] }}</span>
                                <h3 class="text-xl sm:text-2xl font-bold text-white font-heading group-hover:text-amber-400 transition-colors">
                                    {{ $gw['name'] }}
                                </h3>
                            </div>
                        </div>

                        <!-- Card Body -->
                        <div class="p-6 sm:p-7">
                            <p class="text-sm text-slate-300 leading-relaxed mb-6 font-light">
                                {{ $gw['desc'] }}
                            </p>

                            <!-- Highlights Grid -->
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 pt-4 border-t border-slate-800">
                                @foreach($gw['highlights'] as $hl)
                                    <div class="flex items-start gap-2 text-xs text-slate-300">
                                        <svg class="w-4 h-4 text-amber-400 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        <span>{{ $hl }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <!-- Card Footer Action -->
                    <div class="px-6 sm:px-7 pb-6 pt-2">
                        <button type="button" 
                                @click="$store.quoteModal.open('{{ $gw['name'] }} Routing Inquiry')"
                                class="w-full py-3 px-4 rounded-xl text-xs font-bold uppercase tracking-wider bg-slate-800/80 hover:bg-amber-500 hover:text-slate-950 text-white border border-slate-700 hover:border-amber-400 transition-all text-center flex items-center justify-center gap-2 group/btn">
                            <span>Inquire Routing via {{ explode(' ', $gw['name'])[0] }}</span>
                            <svg class="w-3.5 h-3.5 group-hover/btn:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                            </svg>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>


<!-- ==========================================
     SECTION 4: GLOBAL CONNECTION & CAPABILITIES
     ========================================== -->
<section class="py-20 lg:py-28 bg-[#081F3D] text-white relative overflow-hidden">
    <!-- Subtle Grid & World Map Motif -->
    <div class="absolute inset-0 bg-dot-pattern-dark opacity-30"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[800px] h-[500px] bg-[#1261A0]/15 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16" data-reveal>
            <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold bg-amber-500/20 text-amber-400 border border-amber-500/30 uppercase tracking-wider mb-3">
                Worldwide Reach
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white font-heading tracking-tight">
                Connecting Your Business to the World
            </h2>
            <p class="mt-4 text-base sm:text-lg text-slate-300 leading-relaxed font-light">
                Bridging Indian manufacturing hubs with primary global maritime gateways, inland container terminals, and international airports.
            </p>
        </div>

        <!-- 4 Qualitative Strategic Pillars (No fabricated numbers) -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Global Reach -->
            <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-6 backdrop-blur-sm hover:border-amber-500/50 transition-all group" data-reveal>
                <div class="w-12 h-12 rounded-xl bg-[#1261A0]/30 text-amber-400 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke-width="2"/><path stroke-width="2" d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-white font-heading mb-2">Global Reach</h3>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Direct access to international shipping lines and air freight carriers across the Americas, Europe, Middle East, Africa, and Asia-Pacific.
                </p>
            </div>

            <!-- Multi-Modal Logistics -->
            <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-6 backdrop-blur-sm hover:border-amber-500/50 transition-all group" data-reveal data-reveal-delay="100">
                <div class="w-12 h-12 rounded-xl bg-[#1261A0]/30 text-amber-400 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                </div>
                <h3 class="text-lg font-bold text-white font-heading mb-2">Multi-Modal Logistics</h3>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Seamless transitions across road haulage, rail CFS, container depots, and deep-sea vessels without handling friction.
                </p>
            </div>

            <!-- Reliable Partnerships -->
            <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-6 backdrop-blur-sm hover:border-amber-500/50 transition-all group" data-reveal data-reveal-delay="200">
                <div class="w-12 h-12 rounded-xl bg-[#1261A0]/30 text-amber-400 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <h3 class="text-lg font-bold text-white font-heading mb-2">Reliable Partnerships</h3>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Coordinated relationships with certified transport agents, container freight stations, and bonded warehouse operators.
                </p>
            </div>

            <!-- Efficient Coordination -->
            <div class="bg-slate-900/70 border border-slate-800 rounded-2xl p-6 backdrop-blur-sm hover:border-amber-500/50 transition-all group" data-reveal data-reveal-delay="300">
                <div class="w-12 h-12 rounded-xl bg-[#1261A0]/30 text-amber-400 flex items-center justify-center mb-4 group-hover:scale-110 transition-transform">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                </div>
                <h3 class="text-lg font-bold text-white font-heading mb-2">Efficient Coordination</h3>
                <p class="text-xs text-slate-400 leading-relaxed">
                    Continuous monitoring, proactive milestone reporting, and vigilant tracking from origin dispatch through final delivery.
                </p>
            </div>
        </div>
    </div>
</section>


<!-- ==========================================
     SECTION 5: WHY CHOOSE US
     ========================================== -->
<section class="py-20 lg:py-28 bg-slate-50 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16" data-reveal>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-[#1261A0] uppercase tracking-wider mb-3">
                Value-Driven Logistics
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#081F3D] font-heading tracking-tight">
                Why Businesses Trust Jeevit International
            </h2>
            <p class="mt-4 text-base sm:text-lg text-slate-600 leading-relaxed">
                Logistics isn't just about moving cargo; it’s about providing peace of mind through dependability, responsiveness, and expert handling.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- 1: Reliable Service -->
            <div class="bg-white rounded-2xl p-7 border border-slate-200/90 shadow-sm hover:shadow-lg transition-all" data-reveal>
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-5 font-bold">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-[#081F3D] font-heading mb-2">Reliable Service</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    We prioritize consistent and dependable logistics execution, giving your commercial shipments predictable timing and reliable routing.
                </p>
            </div>

            <!-- 2: Global Connectivity -->
            <div class="bg-white rounded-2xl p-7 border border-slate-200/90 shadow-sm hover:shadow-lg transition-all" data-reveal data-reveal-delay="100">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#1261A0] flex items-center justify-center mb-5 font-bold">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke-width="2"/><path stroke-width="2" d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-[#081F3D] font-heading mb-2">Global Connectivity</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Solutions tailored for domestic industrial haulage and international sea and air freight across major commercial continents.
                </p>
            </div>

            <!-- 3: Customer-Focused Support -->
            <div class="bg-white rounded-2xl p-7 border border-slate-200/90 shadow-sm hover:shadow-lg transition-all" data-reveal data-reveal-delay="200">
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-5 font-bold">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-[#081F3D] font-heading mb-2">Customer-Focused Support</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Personalized logistics assistance based on individual shipment requirements, with direct communication lines to responsible coordinators.
                </p>
            </div>

            <!-- 4: Flexible Solutions -->
            <div class="bg-white rounded-2xl p-7 border border-slate-200/90 shadow-sm hover:shadow-lg transition-all" data-reveal>
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#1261A0] flex items-center justify-center mb-5 font-bold">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                </div>
                <h3 class="text-xl font-bold text-[#081F3D] font-heading mb-2">Flexible Solutions</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Air, ocean, road, and multimodal freight configurations adjusted to match your shipment volumes, timelines, and commercial budgets.
                </p>
            </div>

            <!-- 5: Secure Cargo Handling -->
            <div class="bg-white rounded-2xl p-7 border border-slate-200/90 shadow-sm hover:shadow-lg transition-all" data-reveal data-reveal-delay="100">
                <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center mb-5 font-bold">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-[#081F3D] font-heading mb-2">Secure Cargo Handling</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Professional supervision during container stuffing, sealing, port handling, and transit to prevent cargo damage or loss.
                </p>
            </div>

            <!-- 6: Transparent Communication -->
            <div class="bg-white rounded-2xl p-7 border border-slate-200/90 shadow-sm hover:shadow-lg transition-all" data-reveal data-reveal-delay="200">
                <div class="w-12 h-12 rounded-xl bg-blue-50 text-[#1261A0] flex items-center justify-center mb-5 font-bold">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-[#081F3D] font-heading mb-2">Transparent Communication</h3>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Clear shipment-related communication, honest tariff structures, and proactive updates from initial enquiry through delivery completion.
                </p>
            </div>
        </div>
    </div>
</section>


<!-- ==========================================
     SECTION 5B: CARGO EQUIPMENT & FLEET INFRASTRUCTURE
     ========================================== -->
<section class="py-20 lg:py-28 bg-white relative overflow-hidden border-t border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16" data-reveal>
            <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold bg-blue-100 text-[#1261A0] uppercase tracking-wider mb-3">
                Fleet & Equipment Capability
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#081F3D] font-heading tracking-tight">
                Engineered for Safe Multi-Modal Cargo Movement
            </h2>
            <p class="mt-4 text-base sm:text-lg text-slate-600 leading-relaxed">
                Whether deploying 20ft/40ft ocean container fleets, temperature-regulated reefers, or chartered aircraft ULDs, our equipment is vetted for international cargo protection.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- 1: Standard Dry Van Containers -->
            <div class="bg-slate-50 rounded-2xl border border-slate-200/90 overflow-hidden hover:shadow-xl transition-all duration-300 group flex flex-col justify-between" data-reveal>
                <div>
                    <div class="relative h-48 w-full overflow-hidden bg-slate-900">
                        <img src="https://images.unsplash.com/photo-1518241353330-0f7941c2d9b5?auto=format&fit=crop&w=800&q=80" 
                             alt="Dry Van ISO Containers" 
                             class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700 filter brightness-95"
                             loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                        <span class="absolute top-3.5 right-3.5 text-[11px] font-semibold tracking-wider uppercase text-white bg-slate-950/80 backdrop-blur-md px-3 py-1 rounded-full border border-white/20">
                            20ft & 40ft General Cargo
                        </span>
                        <div class="absolute bottom-3 left-4 text-white">
                            <h3 class="text-lg font-bold font-heading">Standard Dry Van (DV)</h3>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-xs text-slate-600 leading-relaxed mb-4">
                            Heavy-duty Corten steel weather-tight containers designed for manufactured goods, textiles, industrial machinery, ceramics, and boxed retail merchandise.
                        </p>
                        <div class="space-y-1.5 pt-3 border-t border-slate-200 text-xs text-slate-700">
                            <div class="flex justify-between">
                                <span class="text-slate-500">20ft Capacity:</span>
                                <span class="font-bold text-[#081F3D]">33.2 CBM / 28,200 kg Payload</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">40ft Capacity:</span>
                                <span class="font-bold text-[#081F3D]">67.7 CBM / 28,750 kg Payload</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="px-6 pb-6 pt-2 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] font-bold text-[#1261A0] uppercase tracking-wider">FCL & LCL Ready</span>
                    <button type="button" @click="$store.quoteModal.open('Dry Van Container')" class="text-xs font-semibold text-amber-600 hover:text-amber-700">Quote Container →</button>
                </div>
            </div>

            <!-- 2: 40ft High Cube (40HC) -->
            <div class="bg-slate-50 rounded-2xl border border-slate-200/90 overflow-hidden hover:shadow-xl transition-all duration-300 group flex flex-col justify-between" data-reveal data-reveal-delay="100">
                <div>
                    <div class="relative h-48 w-full overflow-hidden bg-slate-900">
                        <img src="https://images.unsplash.com/photo-1587293852726-70cdb56c2866?auto=format&fit=crop&w=800&q=80" 
                             alt="40ft High Cube Container" 
                             class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700 filter brightness-95"
                             loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                        <span class="absolute top-3.5 right-3.5 text-[11px] font-semibold tracking-wider uppercase text-white bg-slate-950/80 backdrop-blur-md px-3 py-1 rounded-full border border-white/20">
                            Extra Vertical Height
                        </span>
                        <div class="absolute bottom-3 left-4 text-white">
                            <h3 class="text-lg font-bold font-heading">40ft High Cube (40HC)</h3>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-xs text-slate-600 leading-relaxed mb-4">
                            Offers an additional 1 foot of vertical clearance, providing 76.2 CBM volume—ideal for lightweight voluminous cargo, apparel, cartons, and bulky equipment.
                        </p>
                        <div class="space-y-1.5 pt-3 border-t border-slate-200 text-xs text-slate-700">
                            <div class="flex justify-between">
                                <span class="text-slate-500">Internal Height:</span>
                                <span class="font-bold text-[#081F3D]">2.70 m (8 ft 10 in)</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Cubic Capacity:</span>
                                <span class="font-bold text-[#081F3D]">76.2 CBM / 28,600 kg Payload</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="px-6 pb-6 pt-2 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] font-bold text-[#1261A0] uppercase tracking-wider">High Volume Export</span>
                    <button type="button" @click="$store.quoteModal.open('40ft High Cube')" class="text-xs font-semibold text-amber-600 hover:text-amber-700">Quote High Cube →</button>
                </div>
            </div>

            <!-- 3: Reefer Refrigerated Containers -->
            <div class="bg-slate-50 rounded-2xl border border-slate-200/90 overflow-hidden hover:shadow-xl transition-all duration-300 group flex flex-col justify-between" data-reveal data-reveal-delay="200">
                <div>
                    <div class="relative h-48 w-full overflow-hidden bg-slate-900">
                        <img src="{{ asset('images/truck2.jpeg') }}" 
                             alt="Jeevit International Refrigerated Reefer Truck" 
                             class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700 filter brightness-95"
                             loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                        <span class="absolute top-3.5 right-3.5 text-[11px] font-semibold tracking-wider uppercase text-white bg-slate-950/80 backdrop-blur-md px-3 py-1 rounded-full border border-white/20">
                            Cold Chain Controlled
                        </span>
                        <div class="absolute bottom-3 left-4 text-white">
                            <h3 class="text-lg font-bold font-heading">Refrigerated Reefers</h3>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-xs text-slate-600 leading-relaxed mb-4">
                            Precision thermal regulation across sea and highway routes with diesel gensets, protecting pharmaceuticals, active ingredients, seafood, and fresh perishables.
                        </p>
                        <div class="space-y-1.5 pt-3 border-t border-slate-200 text-xs text-slate-700">
                            <div class="flex justify-between">
                                <span class="text-slate-500">Thermal Band:</span>
                                <span class="font-bold text-amber-600">-25°C to +25°C Strict Setpoint</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Monitoring:</span>
                                <span class="font-bold text-[#081F3D]">Data-Logger PTI Certified</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="px-6 pb-6 pt-2 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] font-bold text-emerald-600 uppercase tracking-wider">Pharma & Agro Safe</span>
                    <button type="button" @click="$store.quoteModal.open('Reefer Container')" class="text-xs font-semibold text-amber-600 hover:text-amber-700">Quote Reefer →</button>
                </div>
            </div>

            <!-- 4: Flat Rack & Open Top -->
            <div class="bg-slate-50 rounded-2xl border border-slate-200/90 overflow-hidden hover:shadow-xl transition-all duration-300 group flex flex-col justify-between" data-reveal>
                <div>
                    <div class="relative h-48 w-full overflow-hidden bg-slate-900">
                        <img src="https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=800&q=80" 
                             alt="Flat Rack Project Cargo Equipment" 
                             class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700 filter brightness-95"
                             loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                        <span class="absolute top-3.5 right-3.5 text-[11px] font-semibold tracking-wider uppercase text-white bg-slate-950/80 backdrop-blur-md px-3 py-1 rounded-full border border-white/20">
                            Over-Dimensional (ODC)
                        </span>
                        <div class="absolute bottom-3 left-4 text-white">
                            <h3 class="text-lg font-bold font-heading">Flat Rack & Open Top</h3>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-xs text-slate-600 leading-relaxed mb-4">
                            Specialized heavy-lift equipment with collapsible end walls and crane top-loading capabilities for oversized industrial machinery, boilers, and transformers.
                        </p>
                        <div class="space-y-1.5 pt-3 border-t border-slate-200 text-xs text-slate-700">
                            <div class="flex justify-between">
                                <span class="text-slate-500">Handling Type:</span>
                                <span class="font-bold text-[#081F3D]">Top Crane Loading & Heavy Lashing</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Payload Capacity:</span>
                                <span class="font-bold text-[#081F3D]">Up to 45,000 kg Project Rating</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="px-6 pb-6 pt-2 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] font-bold text-[#1261A0] uppercase tracking-wider">Heavy Machinery</span>
                    <button type="button" @click="$store.quoteModal.open('Project Cargo Flat Rack')" class="text-xs font-semibold text-amber-600 hover:text-amber-700">Quote Heavy Lift →</button>
                </div>
            </div>

            <!-- 5: Highway Container Trailer Fleet -->
            <div class="bg-slate-50 rounded-2xl border border-slate-200/90 overflow-hidden hover:shadow-xl transition-all duration-300 group flex flex-col justify-between" data-reveal data-reveal-delay="100">
                <div>
                    <div class="relative h-48 w-full overflow-hidden bg-slate-900">
                        <img src="https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=800&q=80" 
                             alt="Container Trailer Truck Fleet" 
                             class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700 filter brightness-95"
                             loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                        <span class="absolute top-3.5 right-3.5 text-[11px] font-semibold tracking-wider uppercase text-white bg-slate-950/80 backdrop-blur-md px-3 py-1 rounded-full border border-white/20">
                            Pan-India Road Haulage
                        </span>
                        <div class="absolute bottom-3 left-4 text-white">
                            <h3 class="text-lg font-bold font-heading">Multi-Axle Container Chassis</h3>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-xs text-slate-600 leading-relaxed mb-4">
                            Dedicated 20ft and 40ft skeletal container trailers providing express surface transport between Gujarat manufacturing clusters, inland ICDs, and coastal ports.
                        </p>
                        <div class="space-y-1.5 pt-3 border-t border-slate-200 text-xs text-slate-700">
                            <div class="flex justify-between">
                                <span class="text-slate-500">Fleet Operations:</span>
                                <span class="font-bold text-[#081F3D]">GPS Monitored Interstate Transit</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Port Corridors:</span>
                                <span class="font-bold text-[#081F3D]">Mundra, Kandla, Nhava & ICDs</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="px-6 pb-6 pt-2 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] font-bold text-[#1261A0] uppercase tracking-wider">Intermodal Feeder</span>
                    <button type="button" @click="$store.quoteModal.open('Road Container Transport')" class="text-xs font-semibold text-amber-600 hover:text-amber-700">Quote Trucking →</button>
                </div>
            </div>

            <!-- 6: Air Freight Aviation ULDs -->
            <div class="bg-slate-50 rounded-2xl border border-slate-200/90 overflow-hidden hover:shadow-xl transition-all duration-300 group flex flex-col justify-between" data-reveal data-reveal-delay="200">
                <div>
                    <div class="relative h-48 w-full overflow-hidden bg-slate-900">
                        <img src="https://images.unsplash.com/photo-1542296332-2e4473faf563?auto=format&fit=crop&w=800&q=80" 
                             alt="Air Cargo Aircraft ULD Pallets" 
                             class="w-full h-full object-cover group-hover:scale-108 transition-transform duration-700 filter brightness-95"
                             loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/80 via-transparent to-transparent"></div>
                        <span class="absolute top-3.5 right-3.5 text-[11px] font-semibold tracking-wider uppercase text-white bg-slate-950/80 backdrop-blur-md px-3 py-1 rounded-full border border-white/20">
                            IATA Certified Aviation
                        </span>
                        <div class="absolute bottom-3 left-4 text-white">
                            <h3 class="text-lg font-bold font-heading">Air Freight ULDs & Pallets</h3>
                        </div>
                    </div>
                    <div class="p-6">
                        <p class="text-xs text-slate-600 leading-relaxed mb-4">
                            Aviation-certified PMC pallets, PAG aircraft contours, and LD3 belly containers ensuring rapid turnaround, cargo security, and priority flight connection.
                        </p>
                        <div class="space-y-1.5 pt-3 border-t border-slate-200 text-xs text-slate-700">
                            <div class="flex justify-between">
                                <span class="text-slate-500">Aircraft Compatibility:</span>
                                <span class="font-bold text-[#081F3D]">Widebody Passenger & Full Freighters</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-slate-500">Security:</span>
                                <span class="font-bold text-[#081F3D]">Certified Cargo Screening & Netting</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="px-6 pb-6 pt-2 border-t border-slate-100 flex items-center justify-between">
                    <span class="text-[11px] font-bold text-[#1261A0] uppercase tracking-wider">Urgent International</span>
                    <button type="button" @click="$store.quoteModal.open('Air Cargo Pallet')" class="text-xs font-semibold text-amber-600 hover:text-amber-700">Quote Air ULD →</button>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ==========================================
     SECTION 6: HOW IT WORKS (TIMELINE)
     ========================================== -->
<section class="py-20 lg:py-28 bg-white relative overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16" data-reveal>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 uppercase tracking-wider mb-3">
                Streamlined Execution
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#081F3D] font-heading tracking-tight">
                Simple Logistics. Seamless Execution.
            </h2>
            <p class="mt-4 text-base sm:text-lg text-slate-600 leading-relaxed">
                A structured, disciplined 5-step operational workflow ensuring complete visibility and timely execution.
            </p>
        </div>

        <!-- 5-Step Process Timeline -->
        <div class="grid grid-cols-1 md:grid-cols-5 gap-6 relative">
            <!-- Step 1 -->
            <div class="relative bg-slate-50 rounded-2xl p-6 border border-slate-200/80 hover:border-blue-400 transition-all flex flex-col justify-between" data-reveal>
                <div>
                    <div class="text-3xl font-extrabold text-[#1261A0] font-heading mb-3">01</div>
                    <h3 class="text-base font-bold text-[#081F3D] mb-2">Share Your Requirement</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Submit origin, destination, commodity details, dimensions, and preferred transit timelines.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-200/60 text-[11px] font-semibold text-slate-400">Step 1 of 5</div>
            </div>

            <!-- Step 2 -->
            <div class="relative bg-slate-50 rounded-2xl p-6 border border-slate-200/80 hover:border-blue-400 transition-all flex flex-col justify-between" data-reveal data-reveal-delay="100">
                <div>
                    <div class="text-3xl font-extrabold text-amber-500 font-heading mb-3">02</div>
                    <h3 class="text-base font-bold text-[#081F3D] mb-2">Get a Tailored Solution</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        We evaluate carrier lanes, rates, and customs guidelines to propose an optimal shipping plan.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-200/60 text-[11px] font-semibold text-slate-400">Step 2 of 5</div>
            </div>

            <!-- Step 3 -->
            <div class="relative bg-slate-50 rounded-2xl p-6 border border-slate-200/80 hover:border-blue-400 transition-all flex flex-col justify-between" data-reveal data-reveal-delay="200">
                <div>
                    <div class="text-3xl font-extrabold text-[#1261A0] font-heading mb-3">03</div>
                    <h3 class="text-base font-bold text-[#081F3D] mb-2">Cargo Coordination</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Container placement, pickup, export paperwork, customs clearance, and terminal gate-in.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-200/60 text-[11px] font-semibold text-slate-400">Step 3 of 5</div>
            </div>

            <!-- Step 4 -->
            <div class="relative bg-slate-50 rounded-2xl p-6 border border-slate-200/80 hover:border-blue-400 transition-all flex flex-col justify-between" data-reveal data-reveal-delay="300">
                <div>
                    <div class="text-3xl font-extrabold text-amber-500 font-heading mb-3">04</div>
                    <h3 class="text-base font-bold text-[#081F3D] mb-2">Shipment Movement</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Active transit via ocean liner, aircraft, or road trailer with milestone updates.
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-200/60 text-[11px] font-semibold text-slate-400">Step 4 of 5</div>
            </div>

            <!-- Step 5 -->
            <div class="relative bg-slate-50 rounded-2xl p-6 border border-slate-200/80 hover:border-blue-400 transition-all flex flex-col justify-between" data-reveal data-reveal-delay="400">
                <div>
                    <div class="text-3xl font-extrabold text-emerald-600 font-heading mb-3">05</div>
                    <h3 class="text-base font-bold text-[#081F3D] mb-2">Successful Delivery</h3>
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Destination customs release, last-mile delivery, and clean signed Proof of Delivery (POD).
                    </p>
                </div>
                <div class="mt-4 pt-3 border-t border-slate-200/60 text-[11px] font-semibold text-emerald-600">Complete ✓</div>
            </div>
        </div>
    </div>
</section>


<!-- ==========================================
     SECTION 7: INDUSTRIES WE SERVE
     ========================================== -->



<!-- ==========================================
     SECTION 8: CTA BANNER
     ========================================== -->
<section class="py-20 lg:py-24 bg-gradient-to-r from-[#040F1F] via-[#081F3D] to-[#0D335D] text-white relative overflow-hidden border-y border-amber-500/30">
    <div class="absolute inset-0 z-0">
        <img src="https://images.unsplash.com/photo-1518241353330-0f7941c2d9b5?auto=format&fit=crop&w=1920&q=80" 
             alt="Ocean cargo container terminal" 
             class="w-full h-full object-cover opacity-15">
        <div class="absolute inset-0 bg-gradient-to-r from-[#040F1F]/90 via-[#081F3D]/80 to-[#0D335D]/90"></div>
    </div>

    <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center" data-reveal>
        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-amber-500/20 text-amber-400 border border-amber-500/30 mb-4 uppercase tracking-wider">
            Ready For Dispatch
        </span>

        <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-white font-heading tracking-tight mb-5">
            Have Cargo to Move? Let's Make It Simple.
        </h2>

        <p class="text-base sm:text-lg text-slate-300 max-w-2xl mx-auto leading-relaxed mb-8 font-light">
            Tell us your logistics requirement and our team will help identify an appropriate shipping solution tailored to your schedules and commercial terms.
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <button type="button" 
                    @click="$store.quoteModal.open()" 
                    class="w-full sm:w-auto px-8 py-4 rounded-xl font-bold text-sm tracking-wide uppercase bg-gradient-to-r from-amber-500 to-amber-600 text-slate-950 hover:from-amber-400 hover:to-amber-500 shadow-xl transition-all">
                Request a Quote
            </button>

            <a href="tel:{{ config('jeevit.phones.primary_clean') }}" 
               class="w-full sm:w-auto px-8 py-4 rounded-xl font-semibold text-sm tracking-wide bg-slate-900/80 hover:bg-slate-800 text-white border border-slate-700 transition-all flex items-center justify-center gap-2">
                <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                <span>Call Logistics Desk</span>
            </a>
        </div>
    </div>
</section>


<!-- ==========================================
     SECTION 9: CONTACT PREVIEW & MAP
     ========================================== -->
<section class="py-20 lg:py-28 bg-slate-50 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <!-- Left Info (5 Cols) -->
            <div class="lg:col-span-5 space-y-6" data-reveal>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-[#1261A0] uppercase tracking-wider">
                    Our Location & Desk
                </span>

                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#081F3D] font-heading">
                    Let's Connect in Ahmedabad
                </h2>

                <p class="text-sm text-slate-600 leading-relaxed">
                    Our office is conveniently located along SG Highway in Jagatpur, Ahmedabad—placing us within rapid reach of Gujarat's vibrant commercial manufacturing clusters and transport networks.
                </p>

                <div class="space-y-4 pt-2">
                    <!-- Address Card -->
                    <div class="bg-white p-4.5 rounded-xl border border-slate-200/90 shadow-sm flex items-start gap-3.5">
                        <div class="w-9 h-9 rounded-lg bg-blue-50 text-[#1261A0] flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        </div>
                        <div>
                            <strong class="text-sm font-bold text-[#081F3D] block">Jeevit International</strong>
                            <p class="text-xs text-slate-600 leading-relaxed mt-0.5">
                                {{ config('jeevit.address.full') }}
                            </p>
                            <a href="{{ config('jeevit.address.directions_url') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-xs font-bold text-[#1261A0] hover:text-amber-600 mt-2">
                                <span>Get Directions on Google Maps</span>
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                            </a>
                        </div>
                    </div>

                    <!-- Direct Numbers -->
                    <div class="bg-white p-4.5 rounded-xl border border-slate-200/90 shadow-sm flex items-start gap-3.5">
                        <div class="w-9 h-9 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        </div>
                        <div>
                            <strong class="text-sm font-bold text-[#081F3D] block">Phone & Mobile</strong>
                            <div class="flex flex-wrap gap-x-4 gap-y-1 mt-1 text-xs">
                                <a href="tel:{{ config('jeevit.phones.primary_clean') }}" class="font-semibold text-slate-700 hover:text-amber-600">
                                    {{ config('jeevit.phones.primary') }}
                                </a>
                                <a href="tel:{{ config('jeevit.phones.secondary_clean') }}" class="text-slate-600 hover:text-amber-600">
                                    {{ config('jeevit.phones.secondary') }}
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Email & Hours -->
                    <div class="bg-white p-4.5 rounded-xl border border-slate-200/90 shadow-sm flex items-start gap-3.5">
                        <div class="w-9 h-9 rounded-lg bg-blue-50 text-[#1261A0] flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        </div>
                        <div>
                            <strong class="text-sm font-bold text-[#081F3D] block">Inquiries & Office Hours</strong>
                            <p class="text-xs text-slate-600 mt-0.5">
                                <a href="mailto:{{ config('jeevit.emails.info') }}" class="text-[#1261A0] font-medium hover:underline">{{ config('jeevit.emails.info') }}</a>
                            </p>
                            <p class="text-[11px] text-slate-500 mt-1">
                                {{ config('jeevit.working_hours.days') }}: {{ config('jeevit.working_hours.time') }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Map Embed (7 Cols) -->
            <div class="lg:col-span-7" data-reveal data-reveal-delay="100">
                <div class="bg-white rounded-3xl p-3 shadow-xl border border-slate-200/90 overflow-hidden">
                    <div class="relative w-full h-[400px] sm:h-[450px] rounded-2xl overflow-hidden">
                        <iframe src="{{ config('jeevit.address.map_embed_url') }}" 
                                width="100%" 
                                height="100%" 
                                style="border:0;" 
                                allowfullscreen="" 
                                loading="lazy" 
                                referrerpolicy="no-referrer-when-downgrade"
                                title="Jeevit International Office Location at Ganesh Glory, SG Highway, Ahmedabad"></iframe>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
