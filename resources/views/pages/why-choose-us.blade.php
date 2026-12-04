@extends('layouts.app')

@section('title', 'Why Choose Us | Jeevit International Logistics')
@section('meta_description', 'Discover why businesses trust Jeevit International for freight forwarding, customs clearance, and global cargo logistics solutions.')

@section('content')

@include('components.breadcrumb', [
    'title' => 'Why Businesses Trust Jeevit International',
    'subtitle' => 'Built on dependability, meticulous coordination, and genuine customer dedication—delivering seamless freight execution on every shipment.',
    'badge' => 'The Jeevit Standard',
    'items' => [
        ['label' => 'Why Choose Us']
    ],
    'bgImage' => 'https://images.unsplash.com/photo-1601584115197-04ecc0da31d7?auto=format&fit=crop&w=1920&q=80'
])

<!-- Core Pillars Section -->
<section class="py-20 lg:py-28 bg-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16" data-reveal>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 uppercase tracking-wider mb-3">
                Core Advantages
            </span>
            <h2 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#081F3D] font-heading tracking-tight">
                Logistics Engineered Around Your Peace of Mind
            </h2>
            <p class="mt-4 text-base sm:text-lg text-slate-600 leading-relaxed">
                We believe exceptional freight forwarding is measured by punctuality, clear documentation, and prompt problem-solving.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- 1: Reliable Service -->
            <div class="bg-slate-50 rounded-3xl p-8 border border-slate-200/90 hover:border-blue-400 hover:bg-white hover:shadow-xl transition-all" data-reveal>
                <div class="w-14 h-14 rounded-2xl bg-blue-50 text-[#1261A0] flex items-center justify-center mb-6 font-bold">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-[#081F3D] font-heading mb-3">Reliable Service</h3>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    We prioritize consistent and dependable logistics execution. Our team coordinates with certified shipping lines and freight agents to uphold transit commitments.
                </p>
                <div class="pt-4 border-t border-slate-200/60 text-xs font-semibold text-[#1261A0]">
                    ✓ Disciplined schedules & minimal delays
                </div>
            </div>

            <!-- 2: Global Connectivity -->
            <div class="bg-slate-50 rounded-3xl p-8 border border-slate-200/90 hover:border-blue-400 hover:bg-white hover:shadow-xl transition-all" data-reveal data-reveal-delay="100">
                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mb-6 font-bold">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke-width="2"/><path stroke-width="2" d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-[#081F3D] font-heading mb-3">Global Connectivity</h3>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Solutions tailored for domestic inland haulage and international sea and air freight connecting major ports in North America, Europe, Africa, Asia, and the Middle East.
                </p>
                <div class="pt-4 border-t border-slate-200/60 text-xs font-semibold text-amber-600">
                    ✓ Broad multi-country transit routes
                </div>
            </div>

            <!-- 3: Customer-Focused Support -->
            <div class="bg-slate-50 rounded-3xl p-8 border border-slate-200/90 hover:border-blue-400 hover:bg-white hover:shadow-xl transition-all" data-reveal data-reveal-delay="200">
                <div class="w-14 h-14 rounded-2xl bg-blue-50 text-[#1261A0] flex items-center justify-center mb-6 font-bold">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-[#081F3D] font-heading mb-3">Customer-Focused Support</h3>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Personalized logistics assistance based on individual shipment requirements. You speak directly with knowledgeable freight managers who know your business.
                </p>
                <div class="pt-4 border-t border-slate-200/60 text-xs font-semibold text-[#1261A0]">
                    ✓ No automated phone trees or ticketing walls
                </div>
            </div>

            <!-- 4: Flexible Solutions -->
            <div class="bg-slate-50 rounded-3xl p-8 border border-slate-200/90 hover:border-blue-400 hover:bg-white hover:shadow-xl transition-all" data-reveal>
                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mb-6 font-bold">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7"/></svg>
                </div>
                <h3 class="text-xl font-bold text-[#081F3D] font-heading mb-3">Flexible Solutions</h3>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Air, ocean (FCL/LCL), road, and multimodal transportation options adjusted dynamically based on your volume, seasonal surges, and budget parameters.
                </p>
                <div class="pt-4 border-t border-slate-200/60 text-xs font-semibold text-amber-600">
                    ✓ Tailored shipping modes per shipment
                </div>
            </div>

            <!-- 5: Secure Cargo Handling -->
            <div class="bg-slate-50 rounded-3xl p-8 border border-slate-200/90 hover:border-blue-400 hover:bg-white hover:shadow-xl transition-all" data-reveal data-reveal-delay="100">
                <div class="w-14 h-14 rounded-2xl bg-blue-50 text-[#1261A0] flex items-center justify-center mb-6 font-bold">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-[#081F3D] font-heading mb-3">Secure Cargo Handling</h3>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Professional coordination throughout the logistics journey. Supervised container stuffing, physical strapping verification, and strict seal integrity.
                </p>
                <div class="pt-4 border-t border-slate-200/60 text-xs font-semibold text-[#1261A0]">
                    ✓ Supervised handling at docks and yards
                </div>
            </div>

            <!-- 6: Transparent Communication -->
            <div class="bg-slate-50 rounded-3xl p-8 border border-slate-200/90 hover:border-blue-400 hover:bg-white hover:shadow-xl transition-all" data-reveal data-reveal-delay="200">
                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mb-6 font-bold">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                </div>
                <h3 class="text-xl font-bold text-[#081F3D] font-heading mb-3">Transparent Communication</h3>
                <p class="text-sm text-slate-600 leading-relaxed mb-4">
                    Clear shipment-related communication from enquiry through completion. We provide timely updates, honest cost breakdowns, and rapid notification of any weather or port delays.
                </p>
                <div class="pt-4 border-t border-slate-200/60 text-xs font-semibold text-amber-600">
                    ✓ No hidden fees or unexpected charges
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Direct Call to Action -->
<section class="py-16 bg-[#081F3D] text-white">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-6">
        <h3 class="text-2xl sm:text-3xl font-extrabold font-heading">
            Experience the Difference of Attentive Logistics Coordination
        </h3>
        <p class="text-base text-slate-300 max-w-2xl mx-auto font-light leading-relaxed">
            Contact our office at Ganesh Glory, Ahmedabad, to discuss your freight requirements and request custom quotes.
        </p>
        <div class="flex flex-col sm:flex-row justify-center gap-4 pt-2">
            <button type="button" 
                    @click="$store.quoteModal.open()" 
                    class="px-8 py-4 rounded-xl font-bold text-xs uppercase tracking-wider bg-amber-500 hover:bg-amber-400 text-slate-950 transition-all shadow-lg">
                Request a Quote
            </button>
            <a href="{{ route('contact') }}" class="px-8 py-4 rounded-xl font-semibold text-xs uppercase tracking-wider bg-slate-800 hover:bg-slate-700 text-white border border-slate-600 transition-all">
                Contact Desk
            </a>
        </div>
    </div>
</section>

@endsection
