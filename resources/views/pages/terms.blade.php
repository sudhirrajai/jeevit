@extends('layouts.app')

@section('title', 'Terms & Conditions | Jeevit International')
@section('meta_description', 'Terms and conditions governing freight quotation and logistics coordination services by Jeevit International.')

@section('content')

@include('components.breadcrumb', [
    'title' => 'Terms & Conditions',
    'subtitle' => 'General terms governing quotations, freight forwarding coordination, and transportation bookings.',
    'badge' => 'Legal Terms',
    'items' => [
        ['label' => 'Terms & Conditions']
    ]
])

<section class="py-20 lg:py-24 bg-white">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-slate-700 space-y-8 leading-relaxed text-sm sm:text-base">
        <div>
            <h2 class="text-2xl font-bold text-[#081F3D] font-heading mb-3">1. Scope of Quotations</h2>
            <p>
                All freight quotations provided via this website, email, or telephone are based on prevailing carrier tariffs, bunker adjustment factors (BAF), currency exchange rates, and terminal handling charges at the time of quotation. Tariffs are subject to vessel space availability, carrier surcharges, and actual commodity weights and dimensions upon official terminal weigh-in.
            </p>
        </div>

        <div>
            <h2 class="text-2xl font-bold text-[#081F3D] font-heading mb-3">2. Shipper’s Documentation Responsibility</h2>
            <p>
                The shipper or consignee is solely responsible for ensuring accuracy, completeness, and legitimacy of all commercial invoices, packing lists, export-import licences, and declarations provided for customs brokerage and international shipping.
            </p>
        </div>

        <div>
            <h2 class="text-2xl font-bold text-[#081F3D] font-heading mb-3">3. Carriage & Regulatory Protocols</h2>
            <p>
                Carriage by sea, air, and land is conducted in accordance with international conventions (including Hague-Visby Rules, Montreal Convention, and Indian Carriage of Goods Act) and the terms specified on individual carrier Bills of Lading (B/L) or Air Waybills (AWB).
            </p>
        </div>

        <div>
            <h2 class="text-2xl font-bold text-[#081F3D] font-heading mb-3">4. Limitation of Liability & Marine Insurance</h2>
            <p>
                Jeevit International acts as a freight forwarder and logistics coordinator. Clients are strongly advised to obtain comprehensive marine cargo transit insurance to safeguard against unforeseen maritime hazards, weather disruption, general average, or theft.
            </p>
        </div>

        <div>
            <h2 class="text-2xl font-bold text-[#081F3D] font-heading mb-3">5. Jurisdiction</h2>
            <p>
                All matters, transactions, and disputes relating to services coordinated through Jeevit International shall be subject to the exclusive jurisdiction of the competent courts in Ahmedabad, Gujarat, India.
            </p>
        </div>
    </div>
</section>

@endsection
