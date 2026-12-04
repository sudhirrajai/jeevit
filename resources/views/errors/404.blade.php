@extends('layouts.app')

@section('title', '404 - Shipment Route Not Found | Jeevit International')
@section('meta_robots', 'noindex, follow')

@section('content')

<section class="min-h-[75vh] flex items-center justify-center bg-slate-50 py-20 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    <div class="max-w-2xl mx-auto text-center relative z-10" data-reveal>
        <!-- Logistics Cargo Container / Waybill 404 Illustration -->
        <div class="w-24 h-24 sm:w-28 sm:h-28 mx-auto rounded-3xl bg-amber-500/10 border-2 border-amber-500/30 text-amber-600 flex items-center justify-center mb-8 shadow-inner">
            <svg class="w-14 h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4M12 12l4-2m-4 2l-4-2m4 2v5"/>
            </svg>
        </div>

        <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-widest bg-rose-100 text-rose-700 mb-3">
            Error 404 • Destination Unknown
        </span>

        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#081F3D] font-heading tracking-tight mb-4">
            Looks Like This Shipment Took the Wrong Route.
        </h1>

        <p class="text-base text-slate-600 leading-relaxed mb-8 max-w-lg mx-auto">
            The webpage or logistics document you were looking for doesn’t exist or might have been relocated to another berth.
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('home') }}" 
               class="w-full sm:w-auto px-7 py-3.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-[#081F3D] hover:bg-[#1261A0] text-white shadow-lg transition-all flex items-center justify-center gap-2">
                <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                <span>Return Home</span>
            </a>

            <a href="{{ route('services.index') }}" 
               class="w-full sm:w-auto px-7 py-3.5 rounded-xl font-semibold text-xs uppercase tracking-wider bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 transition-all text-center">
                Browse Services
            </a>

            <a href="{{ route('contact') }}" 
               class="w-full sm:w-auto px-7 py-3.5 rounded-xl font-semibold text-xs uppercase tracking-wider bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 transition-all text-center">
                Contact Desk
            </a>
        </div>
    </div>
</section>

@endsection
