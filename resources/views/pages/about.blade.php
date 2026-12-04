@extends('layouts.app')

@section('title', 'About Us | Jeevit International Logistics Ahmedabad')
@section('meta_description', 'Learn about Jeevit International - an international freight forwarding and logistics service provider based in Ahmedabad, Gujarat, India.')

@section('content')

@include('components.breadcrumb', [
    'title' => 'Connecting Global Trade with Dependability',
    'subtitle' => 'Jeevit International is an international freight forwarding and cargo logistics partner committed to reliable, transparent, and responsive transportation solutions.',
    'badge' => 'About Jeevit International',
    'items' => [
        ['label' => 'About Us']
    ],
    'bgImage' => 'https://images.unsplash.com/photo-1542296332-2e4473faf563?auto=format&fit=crop&w=1920&q=80'
])

<!-- Company Introduction & Approach -->
<section class="py-20 lg:py-24 bg-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">
            <!-- Left Info (7 cols) -->
            <div class="lg:col-span-7 space-y-6" data-reveal>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-100 text-[#1261A0] text-xs font-bold uppercase tracking-wider">
                    Company Introduction
                </div>

                <h2 class="text-3xl sm:text-4xl font-extrabold text-[#081F3D] font-heading leading-tight">
                    A Dedicated Logistics Partner Rooted in Integrity & Precision
                </h2>

                <p class="text-base text-slate-600 leading-relaxed">
                    Headquartered at <strong>Ganesh Glory on SG Highway, Ahmedabad</strong>, <strong>Jeevit International</strong> operates as a strategic bridge for businesses requiring smooth cargo flow. Situated in one of India’s most industrially vibrant states, we understand firsthand the competitive pressures manufacturers and traders face to get goods to international destinations on time and in flawless condition.
                </p>

                <p class="text-base text-slate-600 leading-relaxed">
                    Our operations encompass air cargo booking, ocean freight (FCL and LCL), port and customs clearance, bonded storage, and domestic container trucking. By focusing on meticulous planning and clear, direct client communication, we simplify the intricacies of modern global supply chains.
                </p>

                <div class="p-6 bg-slate-50 rounded-2xl border border-slate-200/90 space-y-3">
                    <h3 class="text-base font-bold text-[#081F3D] font-heading flex items-center gap-2">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-500"></span>
                        Our Operational Approach
                    </h3>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Rather than treating cargo movement as mere booking transactions, we evaluate each shipment individually. We assess product sensitivities, commercial delivery deadlines, regulatory requirements, and route efficiencies to propose logistics paths that minimize delays and avoid surprise demurrage.
                    </p>
                </div>
            </div>

            <!-- Right Image Composition (5 cols) -->
            <div class="lg:col-span-5 relative" data-reveal data-reveal-delay="100">
                <div class="rounded-3xl overflow-hidden shadow-2xl border-4 border-white aspect-[4/3] sm:aspect-[4/5]">
                    <img src="https://images.unsplash.com/photo-1578575437130-527eed3abbec?auto=format&fit=crop&w=1000&q=80" 
                         alt="Ocean container vessel and harbor operations" 
                         class="w-full h-full object-cover">
                </div>

                <div class="absolute -bottom-6 -left-6 bg-[#081F3D] text-white p-6 rounded-2xl shadow-xl border border-slate-700 max-w-xs">
                    <span class="text-xs font-bold text-amber-400 uppercase tracking-wider block mb-1">Gujarat Logistics Hub</span>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Strategic proximity to Western Indian maritime gateways including Mundra, Kandla, Hazira, and Nhava Sheva.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="py-20 lg:py-24 bg-slate-50 relative border-y border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16" data-reveal>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800 uppercase tracking-wider mb-3">
                Guiding Principles
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#081F3D] font-heading">
                Our Mission & Vision
            </h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 max-w-5xl mx-auto">
            <!-- Mission Card -->
            <div class="bg-white rounded-3xl p-8 sm:p-10 border border-slate-200/90 shadow-sm hover:shadow-xl transition-all relative overflow-hidden" data-reveal>
                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center mb-6 font-bold">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                </div>
                <span class="text-xs font-bold tracking-widest uppercase text-amber-600 mb-2 block">Our Mission</span>
                <h3 class="text-2xl font-bold text-[#081F3D] font-heading mb-4">
                    Reliable, Flexible Logistics
                </h3>
                <p class="text-base text-slate-600 leading-relaxed">
                    To deliver reliable, flexible, and customer-oriented logistics solutions that simplify global trade for businesses of every scale, ensuring peace of mind across every nautical and overland mile.
                </p>
            </div>

            <!-- Vision Card -->
            <div class="bg-[#081F3D] text-white rounded-3xl p-8 sm:p-10 border border-slate-800 shadow-xl hover:shadow-2xl transition-all relative overflow-hidden" data-reveal data-reveal-delay="100">
                <div class="w-14 h-14 rounded-2xl bg-[#1261A0]/40 text-amber-400 flex items-center justify-center mb-6 font-bold">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10" stroke-width="2"/><path stroke-width="2" d="M2 12h20M12 2a15.3 15.3 0 014 10 15.3 15.3 0 01-4 10 15.3 15.3 0 01-4-10 15.3 15.3 0 014-10z"/></svg>
                </div>
                <span class="text-xs font-bold tracking-widest uppercase text-amber-400 mb-2 block">Our Vision</span>
                <h3 class="text-2xl font-bold text-white font-heading mb-4">
                    A Trusted Global Freight Partner
                </h3>
                <p class="text-base text-slate-300 leading-relaxed">
                    To become an enduring, trusted logistics partner for domestic and multinational businesses through dependable execution, comprehensive global connectivity, and authentic long-term client relationships.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Core Values -->
<section class="py-20 lg:py-24 bg-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-16" data-reveal>
            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-[#1261A0] uppercase tracking-wider mb-3">
                Foundational Standards
            </span>
            <h2 class="text-3xl sm:text-4xl font-extrabold text-[#081F3D] font-heading">
                Our Core Values
            </h2>
            <p class="mt-4 text-base text-slate-600 leading-relaxed">
                The principles that govern our daily logistics operations, carrier negotiations, and client relationships.
            </p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @foreach($coreValues as $cv)
                <div class="bg-slate-50 rounded-2xl p-7 border border-slate-200/90 hover:border-blue-400 transition-all hover:bg-white hover:shadow-lg" data-reveal>
                    <div class="w-12 h-12 rounded-xl bg-white shadow-sm text-[#1261A0] flex items-center justify-center mb-5 font-bold">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <h3 class="text-xl font-bold text-[#081F3D] font-heading mb-2">{{ $cv['title'] }}</h3>
                    <p class="text-sm text-slate-600 leading-relaxed">{{ $cv['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Logistics Capability Overview -->
<section class="py-20 lg:py-24 bg-[#081F3D] text-white relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-6 space-y-6" data-reveal>
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-500/20 text-amber-400 border border-amber-500/30 uppercase tracking-wider">
                    Infrastructure & Reach
                </span>

                <h2 class="text-3xl sm:text-4xl font-extrabold text-white font-heading">
                    Multimodal Logistics Capability Across Key Corridors
                </h2>

                <p class="text-base text-slate-300 leading-relaxed">
                    Positioned along the Delhi-Mumbai Industrial Corridor (DMIC) in Ahmedabad, Jeevit International leverages rapid transport links to Western India's deepest seaports, leading domestic air cargo terminals, and premier Inland Container Depots (ICDs).
                </p>

                <div class="space-y-3 pt-2 text-sm text-slate-300">
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-md bg-amber-500/20 text-amber-400 flex items-center justify-center shrink-0 mt-0.5">✓</div>
                        <span><strong>Port Connectivity:</strong> Coordinated container stuffing and movement for Mundra, Kandla, Pipavav, Hazira, and Nhava Sheva.</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-md bg-amber-500/20 text-amber-400 flex items-center justify-center shrink-0 mt-0.5">✓</div>
                        <span><strong>Inland Depot Integration:</strong> Seamless coordination with Ahmedabad ICD (Sanand/Khodiyar), Vadodara, and Surat terminals.</span>
                    </div>
                    <div class="flex items-start gap-3">
                        <div class="w-6 h-6 rounded-md bg-amber-500/20 text-amber-400 flex items-center justify-center shrink-0 mt-0.5">✓</div>
                        <span><strong>Air Freight Gateways:</strong> Coordinated dispatch through Ahmedabad (AMD), Mumbai (BOM), and Delhi (DEL) international cargo complexes.</span>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6" data-reveal data-reveal-delay="100">
                <div class="bg-slate-900/90 border border-slate-700 rounded-3xl p-8 backdrop-blur-md shadow-2xl">
                    <h3 class="text-xl font-bold text-white font-heading mb-4">Have Questions About Your Shipment?</h3>
                    <p class="text-sm text-slate-300 leading-relaxed mb-6">
                        Our freight coordinators are ready to evaluate your cargo specifications, routing parameters, and commercial documentation requirements.
                    </p>
                    <div class="flex flex-col sm:flex-row gap-4">
                        <button type="button" 
                                @click="$store.quoteModal.open()" 
                                class="px-6 py-3.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-amber-500 hover:bg-amber-400 text-slate-950 transition-all text-center">
                            Request a Quote
                        </button>
                        <a href="{{ route('contact') }}" class="px-6 py-3.5 rounded-xl font-semibold text-xs uppercase tracking-wider bg-slate-800 hover:bg-slate-700 text-white border border-slate-600 transition-all text-center">
                            Contact Us
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
