<header class="w-full sticky top-0 z-50 shadow-md transition-all duration-300" 
        x-data="{ 
            mobileMenuOpen: false, 
            servicesDropdownOpen: false,
            isScrolled: false
        }"
        @scroll.window="isScrolled = (window.pageYOffset > 20)">
    <!-- Top Bar -->
    <div class="bg-[#040F1F] text-slate-300 text-xs border-b border-slate-800/80 transition-all duration-300 px-4 sm:px-6 lg:px-8"
         :class="isScrolled ? 'py-1 opacity-95' : 'py-2 opacity-100'">
        <div class="max-w-7xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-2">
            <!-- Left Info: Phone & Email -->
            <div class="flex items-center flex-wrap justify-center sm:justify-start gap-4 sm:gap-6">
                <a href="tel:{{ config('jeevit.phones.primary_clean') }}" class="inline-flex items-center gap-1.5 hover:text-amber-400 transition-colors">
                    <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <span>{{ config('jeevit.phones.primary') }}</span>
                </a>
                <a href="mailto:{{ config('jeevit.emails.info') }}" class="inline-flex items-center gap-1.5 hover:text-amber-400 transition-colors">
                    <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <span>{{ config('jeevit.emails.info') }}</span>
                </a>
            </div>

            <!-- Right Info: Working Hours & Location Badge -->
            <div class="hidden md:flex items-center gap-6">
                <div class="inline-flex items-center gap-1.5 text-slate-300">
                    <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>{{ config('jeevit.working_hours.days') }}: {{ config('jeevit.working_hours.time') }}</span>
                </div>
                <div class="inline-flex items-center gap-1.5 text-slate-400">
                    <svg class="w-3.5 h-3.5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span>Ahmedabad, Gujarat</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Navigation Bar -->
    <nav id="main-navbar" 
         class="bg-white transition-all duration-300 px-4 sm:px-6 lg:px-8 border-b border-slate-100"
         :class="isScrolled ? 'py-2 shadow-md' : 'py-2.5 shadow-sm'">
        <div class="max-w-7xl mx-auto flex items-center justify-between">
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center group focus:outline-none focus-visible:ring-2 focus-visible:ring-[#1261A0] rounded-lg py-0.5">
                <img src="{{ asset('images/jeevit_logo.jpg') }}" 
                     alt="Jeevit International - Delivering Trust Everytime" 
                     class="h-14 sm:h-16 lg:h-[4.5rem] w-auto object-contain transition-transform duration-200 group-hover:scale-[1.02]"
                     style="height: 64px;">
            </a>

            <!-- Desktop Navigation Links -->
            <div class="hidden lg:flex items-center space-x-1 xl:space-x-2">
                <!-- Home -->
                <a href="{{ route('home') }}" 
                   class="px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('home') ? 'text-[#1261A0] font-semibold bg-blue-50/70' : 'text-slate-700 hover:text-[#081F3D] hover:bg-slate-50' }}">
                    Home
                </a>

                <!-- About Us -->
                <a href="{{ route('about') }}" 
                   class="px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('about') ? 'text-[#1261A0] font-semibold bg-blue-50/70' : 'text-slate-700 hover:text-[#081F3D] hover:bg-slate-50' }}">
                    About Us
                </a>

                <!-- Services Dropdown -->
                <div class="relative" 
                     @mouseenter="servicesDropdownOpen = true" 
                     @mouseleave="servicesDropdownOpen = false"
                     @keydown.escape="servicesDropdownOpen = false">
                    <a href="{{ route('services.index') }}" 
                       class="inline-flex items-center gap-1.5 px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('services.*') ? 'text-[#1261A0] font-semibold bg-blue-50/70' : 'text-slate-700 hover:text-[#081F3D] hover:bg-slate-50' }}"
                       aria-expanded="false"
                       :aria-expanded="servicesDropdownOpen.toString()">
                        <span>Services</span>
                        <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180 text-amber-500': servicesDropdownOpen }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </a>

                    <!-- Mega Dropdown Panel -->
                    <div x-show="servicesDropdownOpen" 
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 translate-y-2 pointer-events-none"
                         x-transition:enter-end="opacity-100 translate-y-0 pointer-events-auto"
                         x-transition:leave="transition ease-in duration-150"
                         x-transition:leave-start="opacity-100 translate-y-0"
                         x-transition:leave-end="opacity-0 translate-y-2 pointer-events-none"
                         class="absolute left-1/2 -translate-x-1/2 mt-1 w-[680px] bg-white rounded-2xl shadow-2xl border border-slate-100 p-6 z-50 grid grid-cols-2 gap-3"
                         style="display: none;">
                        @foreach(config('jeevit.services') as $sSlug => $sData)
                            <a href="{{ route('services.show', $sSlug) }}" 
                               class="group/item flex items-start p-3 rounded-xl hover:bg-slate-50 border border-transparent hover:border-slate-200/60 transition-all">
                                <div class="w-9 h-9 rounded-lg bg-slate-100 group-hover/item:bg-[#081F3D] text-[#1261A0] group-hover/item:text-amber-400 flex items-center justify-center shrink-0 mr-3 transition-colors shadow-sm">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        @if($sData['icon'] === 'plane')
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                                        @elseif($sData['icon'] === 'ship')
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 17l2 4h12l2-4M3 13h18l-2-6H5l-2 6zM12 7V3"/>
                                        @elseif($sData['icon'] === 'truck')
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0zM13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10h10zm0 0h5l3 3v2h-8v-5z"/>
                                        @elseif($sData['icon'] === 'file-check')
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        @elseif($sData['icon'] === 'globe')
                                            <circle cx="12" cy="12" r="10" stroke-width="2"/><path stroke-width="2" d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/>
                                        @elseif($sData['icon'] === 'warehouse')
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21h18M3 10l9-7 9 7v11H3V10zM9 21v-6a2 2 0 012-2h2a2 2 0 012 2v6"/>
                                        @elseif($sData['icon'] === 'box')
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        @elseif($sData['icon'] === 'arrow-left-right')
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                        @elseif($sData['icon'] === 'thermometer-snowflake')
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v18M3 12h18m-4.5-7.5l-9 9m9 0l-9-9"/>
                                        @else
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        @endif
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-xs font-bold text-[#081F3D] group-hover/item:text-[#1261A0] transition-colors leading-tight">
                                        {{ $sData['title'] }}
                                    </h4>
                                    <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5 leading-snug">
                                        {{ $sData['badge'] }}
                                    </p>
                                </div>
                            </a>
                        @endforeach

                        <div class="col-span-2 pt-3 mt-1 border-t border-slate-100 flex items-center justify-between text-xs text-slate-500">
                            <span>Tailored multimodal cargo movement worldwide.</span>
                            <a href="{{ route('services.index') }}" class="font-semibold text-[#1261A0] hover:text-amber-600 inline-flex items-center gap-1 group/all">
                                View All Services
                                <svg class="w-3.5 h-3.5 group-hover/all:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Why Choose Us -->
                <a href="{{ route('why-choose-us') }}" 
                   class="px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('why-choose-us') ? 'text-[#1261A0] font-semibold bg-blue-50/70' : 'text-slate-700 hover:text-[#081F3D] hover:bg-slate-50' }}">
                    Why Choose Us
                </a>

                <!-- Contact Us -->
                <a href="{{ route('contact') }}" 
                   class="px-3 py-2 text-sm font-medium rounded-lg transition-colors {{ request()->routeIs('contact') ? 'text-[#1261A0] font-semibold bg-blue-50/70' : 'text-slate-700 hover:text-[#081F3D] hover:bg-slate-50' }}">
                    Contact Us
                </a>
            </div>

            <!-- Header Right CTA Action -->
            <div class="hidden sm:flex items-center gap-3">
                <button type="button" 
                        @click="$store.quoteModal.open()" 
                        class="inline-flex items-center justify-center px-4.5 py-2.5 rounded-xl font-semibold text-xs tracking-wide uppercase bg-gradient-to-r from-amber-500 to-amber-600 text-slate-950 hover:from-amber-400 hover:to-amber-500 shadow-md hover:shadow-lg hover:shadow-amber-500/20 active:scale-95 transition-all duration-200 focus:outline-none focus:ring-2 focus:ring-amber-500 focus:ring-offset-2">
                    <svg class="w-4 h-4 mr-1.5 text-slate-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Request a Quote
                </button>
            </div>

            <!-- Mobile Hamburger Toggle -->
            <div class="flex items-center sm:hidden">
                <button type="button" 
                        @click="mobileMenuOpen = !mobileMenuOpen" 
                        class="p-2 rounded-lg text-slate-700 hover:text-[#081F3D] hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-amber-500" 
                        aria-label="Toggle mobile menu"
                        :aria-expanded="mobileMenuOpen.toString()">
                    <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="display: none;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Drawer / Dropdown -->
        <div x-show="mobileMenuOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-2"
             class="lg:hidden border-t border-slate-100 mt-3 pt-3 pb-4 space-y-1 max-h-[calc(100vh-5rem)] overflow-y-auto"
             style="display: none;">
            
            <a href="{{ route('home') }}" 
               @click="mobileMenuOpen = false"
               class="block px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('home') ? 'bg-blue-50 text-[#1261A0] font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                Home
            </a>

            <a href="{{ route('about') }}" 
               @click="mobileMenuOpen = false"
               class="block px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('about') ? 'bg-blue-50 text-[#1261A0] font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                About Us
            </a>

            <!-- Mobile Services Accordion -->
            <div x-data="{ openServicesAccordion: false }" class="border-y border-slate-100 py-1 my-1">
                <button type="button" 
                        @click="openServicesAccordion = !openServicesAccordion" 
                        class="w-full flex items-center justify-between px-3 py-2 text-base font-medium text-slate-700 hover:bg-slate-50 rounded-lg">
                    <span>Our Services</span>
                    <svg class="w-4 h-4 transition-transform duration-200" :class="{ 'rotate-180 text-amber-500': openServicesAccordion }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>
                <div x-show="openServicesAccordion" class="pl-4 pr-2 py-2 space-y-1 bg-slate-50/70 rounded-lg mt-1" style="display: none;">
                    <a href="{{ route('services.index') }}" @click="mobileMenuOpen = false" class="block py-1.5 text-xs font-bold text-[#1261A0] uppercase tracking-wider">
                        All Services Overview →
                    </a>
                    @foreach(config('jeevit.services') as $sSlug => $sData)
                        <a href="{{ route('services.show', $sSlug) }}" 
                           @click="mobileMenuOpen = false" 
                           class="block py-1 text-sm text-slate-600 hover:text-[#081F3D]">
                            {{ $sData['title'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            <a href="{{ route('why-choose-us') }}" 
               @click="mobileMenuOpen = false"
               class="block px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('why-choose-us') ? 'bg-blue-50 text-[#1261A0] font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                Why Choose Us
            </a>

            <a href="{{ route('contact') }}" 
               @click="mobileMenuOpen = false"
               class="block px-3 py-2 rounded-lg text-base font-medium {{ request()->routeIs('contact') ? 'bg-blue-50 text-[#1261A0] font-semibold' : 'text-slate-700 hover:bg-slate-50' }}">
                Contact Us
            </a>

            <div class="pt-3 px-3">
                <button type="button" 
                        @click="mobileMenuOpen = false; $store.quoteModal.open()" 
                        class="w-full flex items-center justify-center px-4 py-3 rounded-xl font-semibold text-sm bg-gradient-to-r from-amber-500 to-amber-600 text-slate-950 shadow-md">
                    Request a Quote
                </button>
            </div>
        </div>
    </nav>
</header>
