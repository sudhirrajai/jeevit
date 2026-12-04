@extends('layouts.app')

@section('title', '500 - Temporary Operational Delay | Jeevit International')
@section('meta_robots', 'noindex, follow')

@section('content')

<section class="min-h-[75vh] flex items-center justify-center bg-slate-50 py-20 px-4 sm:px-6 lg:px-8 relative overflow-hidden">
    <div class="max-w-2xl mx-auto text-center relative z-10" data-reveal>
        <div class="w-24 h-24 sm:w-28 sm:h-28 mx-auto rounded-3xl bg-rose-500/10 border-2 border-rose-500/30 text-rose-600 flex items-center justify-center mb-8 shadow-inner">
            <svg class="w-14 h-14" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
        </div>

        <span class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-widest bg-rose-100 text-rose-700 mb-3">
            Error 500 • Operational Interruption
        </span>

        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#081F3D] font-heading tracking-tight mb-4">
            Temporary Operational Delay.
        </h1>

        <p class="text-base text-slate-600 leading-relaxed mb-8 max-w-lg mx-auto">
            Our server encountered an unexpected situation while processing this logistics request. Our technical team has been notified.
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('home') }}" 
               class="w-full sm:w-auto px-7 py-3.5 rounded-xl font-bold text-xs uppercase tracking-wider bg-[#081F3D] hover:bg-[#1261A0] text-white shadow-lg transition-all flex items-center justify-center gap-2">
                <span>Return Home</span>
            </a>

            <a href="{{ route('contact') }}" 
               class="w-full sm:w-auto px-7 py-3.5 rounded-xl font-semibold text-xs uppercase tracking-wider bg-white hover:bg-slate-100 text-slate-700 border border-slate-300 transition-all text-center">
                Contact Desk Directly
            </a>
        </div>
    </div>
</section>

@endsection
