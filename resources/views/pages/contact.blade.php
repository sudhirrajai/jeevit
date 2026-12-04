@extends('layouts.app')

@section('title', 'Contact Us | Jeevit International Logistics Ahmedabad')
@section('meta_description', 'Contact Jeevit International at Ganesh Glory, SG Highway, Ahmedabad for freight forwarding, customs clearance, and global cargo logistics. Phone: +91 98240 12355.')

@section('content')

@include('components.breadcrumb', [
    'title' => 'Let\'s Move Your Business Forward',
    'subtitle' => 'Our logistics coordinators in Ahmedabad are standing by to assist with freight bookings, route planning, customs paperwork, and competitive cargo tariffs.',
    'badge' => 'Get In Touch',
    'items' => [
        ['label' => 'Contact Us']
    ],
    'bgImage' => 'https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1920&q=80'
])

<!-- Contact Form & Location Details Section -->
<section class="py-20 lg:py-28 bg-slate-50 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">
            
            <!-- Left Contact Info Cards (5 Cols) -->
            <div class="lg:col-span-5 space-y-6" data-reveal>
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-100 text-[#1261A0] text-xs font-bold uppercase tracking-wider">
                    Office & Communication
                </div>

                <h2 class="text-3xl font-extrabold text-[#081F3D] font-heading leading-tight">
                    Jeevit International Logistics Desk
                </h2>

                <p class="text-sm text-slate-600 leading-relaxed">
                    Have an urgent consignment or need to discuss long-term forwarding rates? Connect with us directly or submit your inquiry through the secure message form.
                </p>

                <!-- 1: Address Card -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-blue-50 text-[#1261A0] flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div>
                        <strong class="text-base font-bold text-[#081F3D] block font-heading">Office Address</strong>
                        <p class="text-xs text-slate-600 leading-relaxed mt-1">
                            <strong>{{ config('jeevit.company_name') }}</strong><br>
                            {{ config('jeevit.address.building') }}<br>
                            {{ config('jeevit.address.landmark') }}, {{ config('jeevit.address.road') }}<br>
                            {{ config('jeevit.address.area') }}, {{ config('jeevit.address.city') }}, {{ config('jeevit.address.state') }} {{ config('jeevit.address.pincode') }}<br>
                            {{ config('jeevit.address.country') }}
                        </p>
                        <a href="{{ config('jeevit.address.directions_url') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 text-xs font-bold text-[#1261A0] hover:text-amber-600 mt-3 transition-colors">
                            <span>Open in Google Maps / Get Directions</span>
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/></svg>
                        </a>
                    </div>
                </div>

                <!-- 2: Direct Phone Numbers -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                    </div>
                    <div>
                        <strong class="text-base font-bold text-[#081F3D] block font-heading">Phone Numbers</strong>
                        <div class="space-y-1 mt-1 text-sm">
                            <div>
                                <span class="text-xs text-slate-500">Primary:</span>
                                <a href="tel:{{ config('jeevit.phones.primary_clean') }}" class="font-bold text-[#081F3D] hover:text-amber-600 transition-colors ml-1">
                                    {{ config('jeevit.phones.primary') }}
                                </a>
                            </div>
                            <div>
                                <span class="text-xs text-slate-500">Direct Desk:</span>
                                <a href="tel:{{ config('jeevit.phones.secondary_clean') }}" class="font-semibold text-slate-700 hover:text-amber-600 transition-colors ml-1">
                                    {{ config('jeevit.phones.secondary') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 3: Official Email Inboxes -->
                <div class="bg-white p-6 rounded-2xl border border-slate-200/90 shadow-sm flex items-start gap-4">
                    <div class="w-11 h-11 rounded-xl bg-blue-50 text-[#1261A0] flex items-center justify-center shrink-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                    </div>
                    <div>
                        <strong class="text-base font-bold text-[#081F3D] block font-heading">Email Communication</strong>
                        <div class="space-y-1 mt-1 text-xs">
                            <div>
                                <span class="text-slate-500">General Inquiries:</span>
                                <a href="mailto:{{ config('jeevit.emails.info') }}" class="font-bold text-[#1261A0] hover:text-amber-600 ml-1">
                                    {{ config('jeevit.emails.info') }}
                                </a>
                            </div>
                            <div>
                                <span class="text-slate-500">Direct Contact:</span>
                                <a href="mailto:{{ config('jeevit.emails.primary') }}" class="text-slate-700 hover:text-amber-600 ml-1">
                                    {{ config('jeevit.emails.primary') }}
                                </a>
                            </div>
                            <div>
                                <span class="text-slate-500">Administration:</span>
                                <a href="mailto:{{ config('jeevit.emails.admin') }}" class="text-slate-700 hover:text-amber-600 ml-1">
                                    {{ config('jeevit.emails.admin') }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 4: Working Hours -->
                <div class="bg-white p-5 rounded-2xl border border-slate-200/90 shadow-sm flex items-center gap-4">
                    <div class="w-10 h-10 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    </div>
                    <div class="text-xs">
                        <strong class="text-slate-900 block font-bold">Operational Timings</strong>
                        <span class="text-slate-600">{{ config('jeevit.working_hours.days') }}: {{ config('jeevit.working_hours.time') }}</span>
                    </div>
                </div>
            </div>

            <!-- Right Inbound Contact Form (7 Cols) -->
            <div class="lg:col-span-7" data-reveal data-reveal-delay="100">
                <div class="bg-white rounded-3xl p-8 sm:p-10 shadow-xl border border-slate-200/90">
                    <div class="border-b border-slate-100 pb-5 mb-6">
                        <span class="text-xs font-bold uppercase tracking-wider text-amber-600">Send an Inquiry</span>
                        <h3 class="text-2xl font-extrabold text-[#081F3D] font-heading mt-1">Connect with Our Team</h3>
                        <p class="text-xs text-slate-500 mt-1">Fill out the fields below and our logistics manager will get in touch with you.</p>
                    </div>

                    <form action="{{ route('contact.store') }}" 
                          method="POST" 
                          id="contact-page-form" 
                          class="space-y-4"
                          x-data="{ submitting: false }"
                          @submit="submitting = true">
                        @csrf

                        <!-- Honeypot -->
                        <input type="text" name="hp_verification" value="" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Name -->
                            <div>
                                <label for="contact-name" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Your Full Name <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" 
                                       name="name" 
                                       id="contact-name" 
                                       required 
                                       placeholder="e.g. Kirit Patel" 
                                       value="{{ old('name') }}"
                                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 text-sm text-slate-900 placeholder:text-slate-400 bg-white shadow-sm transition-all">
                                @error('name')
                                    <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Company -->
                            <div>
                                <label for="contact-company" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Company / Organization
                                </label>
                                <input type="text" 
                                       name="company" 
                                       id="contact-company" 
                                       placeholder="e.g. Global Exports Ltd" 
                                       value="{{ old('company') }}"
                                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 text-sm text-slate-900 placeholder:text-slate-400 bg-white shadow-sm transition-all">
                                @error('company')
                                    <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <!-- Email -->
                            <div>
                                <label for="contact-email" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Email Address <span class="text-rose-500">*</span>
                                </label>
                                <input type="email" 
                                       name="email" 
                                       id="contact-email" 
                                       required 
                                       placeholder="e.g. info@company.com" 
                                       value="{{ old('email') }}"
                                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 text-sm text-slate-900 placeholder:text-slate-400 bg-white shadow-sm transition-all">
                                @error('email')
                                    <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Phone -->
                            <div>
                                <label for="contact-phone" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                                    Phone / WhatsApp Number
                                </label>
                                <input type="tel" 
                                       name="phone" 
                                       id="contact-phone" 
                                       placeholder="e.g. +91 98240 12345" 
                                       value="{{ old('phone') }}"
                                       class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 text-sm text-slate-900 placeholder:text-slate-400 bg-white shadow-sm transition-all">
                                @error('phone')
                                    <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Subject -->
                        <div>
                            <label for="contact-subject" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                                Inquiry Subject
                            </label>
                            <input type="text" 
                                   name="subject" 
                                   id="contact-subject" 
                                   placeholder="e.g. Ocean freight inquiry for Mundra to Jebel Ali" 
                                   value="{{ old('subject') }}"
                                   class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 text-sm text-slate-900 placeholder:text-slate-400 bg-white shadow-sm transition-all">
                            @error('subject')
                                <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Message -->
                        <div>
                            <label for="contact-message" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                                Message / Logistics Requirement <span class="text-rose-500">*</span>
                            </label>
                            <textarea name="message" 
                                      id="contact-message" 
                                      rows="4" 
                                      required 
                                      placeholder="Provide details about your shipment, commodity, estimated volume, or any custom questions..." 
                                      class="w-full px-4 py-3 rounded-xl border border-slate-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 text-sm text-slate-900 placeholder:text-slate-400 bg-white shadow-sm transition-all">{{ old('message') }}</textarea>
                            @error('message')
                                <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Submit Button -->
                        <div class="pt-2">
                            <button type="submit" 
                                    :disabled="submitting" 
                                    class="w-full py-4 px-6 rounded-xl font-bold text-xs uppercase tracking-wider bg-gradient-to-r from-[#081F3D] to-[#1261A0] text-white hover:from-[#0B274C] hover:to-[#0284C7] shadow-lg hover:shadow-xl active:scale-[0.99] transition-all flex items-center justify-center gap-2 group disabled:opacity-75 disabled:cursor-not-allowed">
                                <span x-show="!submitting" class="flex items-center gap-2">
                                    <span>Send Message</span>
                                    <svg class="w-4 h-4 text-amber-400 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                    </svg>
                                </span>
                                <span x-show="submitting" class="flex items-center gap-2" style="display: none;">
                                    <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    Sending Message...
                                </span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Full-Width Interactive Google Map Section -->
<section class="py-12 bg-white border-t border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-3xl overflow-hidden shadow-2xl border-4 border-slate-100 relative">
            <div class="w-full h-[450px]">
                <iframe src="{{ config('jeevit.address.map_embed_url') }}" 
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade"
                        title="Jeevit International Office Map Location at Ganesh Glory, SG Highway, Ahmedabad"></iframe>
            </div>
            
            <!-- Map overlay card -->
            <div class="absolute top-4 left-4 bg-white/95 backdrop-blur-md p-4 rounded-xl shadow-lg border border-slate-200 hidden sm:block max-w-xs">
                <span class="text-[10px] font-bold text-amber-600 uppercase tracking-widest block">Main Office</span>
                <strong class="text-sm font-bold text-[#081F3D] block font-heading">Ganesh Glory, SG Highway</strong>
                <p class="text-xs text-slate-500 mt-0.5">Jagatpur, Ahmedabad, Gujarat 382470</p>
                <a href="{{ config('jeevit.address.directions_url') }}" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-[#1261A0] hover:underline mt-2 inline-block">
                    Get Driving Directions →
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
