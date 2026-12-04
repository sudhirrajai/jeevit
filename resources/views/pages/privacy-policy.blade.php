@extends('layouts.app')

@section('title', 'Privacy Policy | Jeevit International')
@section('meta_description', 'Privacy policy for Jeevit International explaining how freight client data and inquiries are handled responsibly.')

@section('content')

@include('components.breadcrumb', [
    'title' => 'Privacy Policy',
    'subtitle' => 'Our commitment to protecting your business inquiries, shipment specifications, and proprietary logistics details.',
    'badge' => 'Legal & Privacy',
    'items' => [
        ['label' => 'Privacy Policy']
    ]
])

<section class="py-20 lg:py-24 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-slate-700 space-y-8 leading-relaxed text-sm sm:text-base">
        <div>
            <h2 class="text-2xl font-bold text-[#081F3D] font-heading mb-3">1. Information We Collect</h2>
            <p>
                When you interact with <strong>Jeevit International</strong> via our quote request forms, contact messages, phone calls, or emails, we collect necessary business communication data. This includes your name, company name, corporate email address, contact telephone numbers, cargo specifications (such as weights, dimensions, commodities, origin, and destination ports).
            </p>
        </div>

        <div>
            <h2 class="text-2xl font-bold text-[#081F3D] font-heading mb-3">2. Purpose of Data Processing</h2>
            <p>
                The information collected is used solely for evaluating shipping parameters, preparing competitive freight quotations, coordinating transport schedules with shipping lines and air carriers, and communicating operational milestones. We do not sell or rent commercial contact details to third-party marketing brokers.
            </p>
        </div>

        <div>
            <h2 class="text-2xl font-bold text-[#081F3D] font-heading mb-3">3. Regulatory & Statutory Disclosure</h2>
            <p>
                In the course of performing freight forwarding, customs clearance, and inland container transportation, necessary documentation (including Shipping Bills, Bills of Entry, Invoices, and Packing Lists) must be submitted to statutory authorities such as Indian Customs (CBIC), port authorities, and regulatory agencies as required by applicable law.
            </p>
        </div>

        <div>
            <h2 class="text-2xl font-bold text-[#081F3D] font-heading mb-3">4. Data Security & Storage</h2>
            <p>
                We maintain appropriate administrative and technical measures to safeguard your information against unauthorized access, disclosure, or misuse.
            </p>
        </div>

        <div>
            <h2 class="text-2xl font-bold text-[#081F3D] font-heading mb-3">5. Contact Our Privacy Desk</h2>
            <p>
                If you have questions regarding this Privacy Policy, please reach us at <a href="mailto:{{ config('jeevit.emails.info') }}" class="text-[#1261A0] font-semibold underline">{{ config('jeevit.emails.info') }}</a> or by mail at 707, Ganesh Glory, Near BSNL Office, Off SG Highway, Jagatpur, Ahmedabad, Gujarat 382470, India.
            </p>
        </div>
    </div>
</section>

@endsection
