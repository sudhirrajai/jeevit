<footer class="bg-[#040F1F] text-slate-300 relative border-t-4 border-amber-500 overflow-hidden">
    <!-- Subtle Background Logistics Accents -->
    <div class="absolute inset-0 bg-dot-pattern-dark pointer-events-none opacity-40"></div>
    <div class="absolute -top-32 -right-32 w-96 h-96 bg-[#1261A0]/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-12">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-8 pb-12 border-b border-slate-800">
            <!-- Col 1: Brand & About (4 cols) -->
            <div class="lg:col-span-4 space-y-5">
                <a href="{{ route('home') }}" class="inline-block group">
                    <div class="bg-white px-4 py-2.5 rounded-xl shadow-lg border border-slate-700/60 transition-transform duration-200 group-hover:scale-[1.02] inline-block">
                        <img src="{{ asset('images/jeevit_logo.jpg') }}" 
                             alt="Jeevit International - Delivering Trust Everytime" 
                             class="h-14 sm:h-16 w-auto object-contain"
                             style="height: 60px;">
                    </div>
                </a>

                <p class="text-sm text-slate-400 leading-relaxed max-w-sm">
                    {{ config('jeevit.description') }} Based in Ahmedabad, delivering dependable freight forwarding and cargo logistics connecting businesses worldwide.
                </p>

                <!-- Core Pillars Mini Badges -->
                <div class="flex flex-wrap gap-2 pt-1">
                    <span class="px-2.5 py-1 text-[11px] font-medium bg-slate-900 border border-slate-800 text-slate-300 rounded-md">
                        Global Freight
                    </span>
                    <span class="px-2.5 py-1 text-[11px] font-medium bg-slate-900 border border-slate-800 text-slate-300 rounded-md">
                        Customs Brokerage
                    </span>
                    <span class="px-2.5 py-1 text-[11px] font-medium bg-slate-900 border border-slate-800 text-slate-300 rounded-md">
                        Multi-Modal
                    </span>
                </div>

                <!-- Social Links -->
                <div class="pt-2 flex items-center space-x-3 text-slate-400">
                    <a href="{{ config('jeevit.social.linkedin') }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-lg bg-slate-900/80 hover:bg-[#1261A0] hover:text-white flex items-center justify-center transition-colors border border-slate-800" aria-label="LinkedIn">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg>
                    </a>
                    <a href="{{ config('jeevit.social.facebook') }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-lg bg-slate-900/80 hover:bg-[#1261A0] hover:text-white flex items-center justify-center transition-colors border border-slate-800" aria-label="Facebook">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8h-3v4h3v12h5v-12h3.642l.358-4h-4v-1.667c0-.955.192-1.333 1.115-1.333h2.885v-5h-3.808c-3.596 0-5.192 1.583-5.192 4.615v3.385z"/></svg>
                    </a>
                    <a href="{{ config('jeevit.social.twitter') }}" target="_blank" rel="noopener noreferrer" class="w-9 h-9 rounded-lg bg-slate-900/80 hover:bg-[#1261A0] hover:text-white flex items-center justify-center transition-colors border border-slate-800" aria-label="X Twitter">
                        <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                    </a>
                </div>
            </div>

            <!-- Col 2: Navigation Links (2 cols) -->
            <div class="lg:col-span-2 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-white">
                    Quick Navigation
                </h3>
                <ul class="space-y-2.5 text-sm">
                    <li>
                        <a href="{{ route('home') }}" class="text-slate-400 hover:text-amber-400 transition-colors inline-flex items-center gap-1.5">
                            <span class="text-amber-500/70">›</span> Home
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('about') }}" class="text-slate-400 hover:text-amber-400 transition-colors inline-flex items-center gap-1.5">
                            <span class="text-amber-500/70">›</span> About Us
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('services.index') }}" class="text-slate-400 hover:text-amber-400 transition-colors inline-flex items-center gap-1.5">
                            <span class="text-amber-500/70">›</span> All Services
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('industries') }}" class="text-slate-400 hover:text-amber-400 transition-colors inline-flex items-center gap-1.5">
                            <span class="text-amber-500/70">›</span> Industries Served
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('why-choose-us') }}" class="text-slate-400 hover:text-amber-400 transition-colors inline-flex items-center gap-1.5">
                            <span class="text-amber-500/70">›</span> Why Choose Us
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('contact') }}" class="text-slate-400 hover:text-amber-400 transition-colors inline-flex items-center gap-1.5">
                            <span class="text-amber-500/70">›</span> Contact & Office
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Col 3: Key Logistics Services (3 cols) -->
            <div class="lg:col-span-3 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-white">
                    Logistics Services
                </h3>
                <ul class="space-y-2.5 text-sm">
                    @foreach(array_slice(config('jeevit.services'), 0, 7) as $sSlug => $sData)
                        <li>
                            <a href="{{ route('services.show', $sSlug) }}" class="text-slate-400 hover:text-amber-400 transition-colors inline-flex items-center gap-1.5">
                                <span class="text-amber-500/70">›</span> {{ $sData['title'] }}
                            </a>
                        </li>
                    @endforeach
                    <li>
                        <a href="{{ route('services.index') }}" class="text-amber-400 hover:text-amber-300 font-semibold text-xs tracking-wider uppercase inline-flex items-center gap-1 mt-1">
                            Explore All Solutions →
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Col 4: Contact & Location (3 cols) -->
            <div class="lg:col-span-3 space-y-4">
                <h3 class="text-xs font-bold uppercase tracking-wider text-white">
                    Corporate Office
                </h3>
                
                <div class="space-y-3 text-sm text-slate-400">
                    <!-- Address -->
                    <div class="flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-amber-400 shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <div class="leading-relaxed">
                            <strong class="text-white block font-medium">Jeevit International</strong>
                            707, Ganesh Glory, Near BSNL Office,<br>
                            Off SG Highway, Jagatpur,<br>
                            Ahmedabad, Gujarat 382470, India
                        </div>
                    </div>

                    <!-- Direct Phones -->
                    <div class="flex items-start gap-2.5 pt-1">
                        <svg class="w-4 h-4 text-amber-400 shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <div class="space-y-0.5">
                            <a href="tel:{{ config('jeevit.phones.primary_clean') }}" class="block text-slate-300 hover:text-amber-400 transition-colors">
                                {{ config('jeevit.phones.primary') }}
                            </a>
                            <a href="tel:{{ config('jeevit.phones.secondary_clean') }}" class="block text-slate-400 hover:text-amber-400 transition-colors">
                                {{ config('jeevit.phones.secondary') }}
                            </a>
                        </div>
                    </div>

                    <!-- Emails -->
                    <div class="flex items-start gap-2.5 pt-1">
                        <svg class="w-4 h-4 text-amber-400 shrink-0 mt-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <div class="space-y-0.5 text-xs">
                            <a href="mailto:{{ config('jeevit.emails.info') }}" class="block text-slate-300 hover:text-amber-400 transition-colors font-medium">
                                {{ config('jeevit.emails.info') }}
                            </a>
                            <a href="mailto:{{ config('jeevit.emails.primary') }}" class="block text-slate-400 hover:text-amber-400 transition-colors">
                                {{ config('jeevit.emails.primary') }}
                            </a>
                            <a href="mailto:{{ config('jeevit.emails.admin') }}" class="block text-slate-400 hover:text-amber-400 transition-colors">
                                {{ config('jeevit.emails.admin') }}
                            </a>
                        </div>
                    </div>

                    <!-- Hours -->
                    <div class="pt-2 text-xs text-slate-400 flex items-center gap-2 border-t border-slate-800/80">
                        <svg class="w-3.5 h-3.5 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ config('jeevit.working_hours.days') }}: {{ config('jeevit.working_hours.time') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Bottom Bar -->
        <div class="pt-8 flex flex-col md:flex-row items-center justify-between text-xs text-slate-400 gap-4">
            <p>
                © {{ date('Y') }} <strong class="text-slate-300 font-semibold">Jeevit International</strong>. All Rights Reserved. International Freight & Cargo Logistics.
            </p>
            <div class="flex items-center space-x-6">
                <a href="{{ route('privacy-policy') }}" class="hover:text-amber-400 transition-colors">Privacy Policy</a>
                <span class="text-slate-700">•</span>
                <a href="{{ route('terms') }}" class="hover:text-amber-400 transition-colors">Terms & Conditions</a>
                <span class="text-slate-700">•</span>
                <a href="{{ route('sitemap') }}" class="hover:text-amber-400 transition-colors">Sitemap</a>
            </div>
        </div>
    </div>
</footer>
