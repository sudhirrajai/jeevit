@props([
    'formId' => 'freight-quote-form',
    'defaultService' => '',
    'isModal' => false,
])

<form action="{{ route('quote.store') }}" 
      method="POST" 
      id="{{ $formId }}" 
      class="space-y-4"
      x-data="{ submitting: false }"
      @submit="submitting = true">
    @csrf

    <!-- Spam mitigation Honeypot -->
    <input type="text" name="hp_verification" value="" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <!-- Full Name -->
        <div>
            <label for="{{ $formId }}-name" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                Full Name <span class="text-rose-500">*</span>
            </label>
            <input type="text" 
                   name="name" 
                   id="{{ $formId }}-name" 
                   required 
                   placeholder="e.g. Rajesh Shah" 
                   value="{{ old('name') }}"
                   class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 text-sm text-slate-900 placeholder:text-slate-400 bg-white transition-all shadow-sm">
            @error('name')
                <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <!-- Company Name -->
        <div>
            <label for="{{ $formId }}-company" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                Company Name
            </label>
            <input type="text" 
                   name="company" 
                   id="{{ $formId }}-company" 
                   placeholder="e.g. Apex Exports Pvt Ltd" 
                   value="{{ old('company') }}"
                   class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 text-sm text-slate-900 placeholder:text-slate-400 bg-white transition-all shadow-sm">
            @error('company')
                <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <!-- Phone Number -->
        <div>
            <label for="{{ $formId }}-phone" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                Phone / WhatsApp <span class="text-rose-500">*</span>
            </label>
            <input type="tel" 
                   name="phone" 
                   id="{{ $formId }}-phone" 
                   required 
                   placeholder="e.g. +91 98240 12345" 
                   value="{{ old('phone') }}"
                   class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 text-sm text-slate-900 placeholder:text-slate-400 bg-white transition-all shadow-sm">
            @error('phone')
                <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <!-- Email Address -->
        <div>
            <label for="{{ $formId }}-email" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                Business Email <span class="text-rose-500">*</span>
            </label>
            <input type="email" 
                   name="email" 
                   id="{{ $formId }}-email" 
                   required 
                   placeholder="e.g. logistics@company.com" 
                   value="{{ old('email') }}"
                   class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 text-sm text-slate-900 placeholder:text-slate-400 bg-white transition-all shadow-sm">
            @error('email')
                <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Service Selection -->
    <div>
        <label for="{{ $formId }}-service" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
            Logistics Service Required
        </label>
        <select name="service" 
                id="{{ $formId }}-service"
                class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 text-sm text-slate-900 bg-white transition-all shadow-sm">
            <option value="">-- Select a Freight or Logistics Service --</option>
            @foreach(config('jeevit.services') as $slug => $srv)
                <option value="{{ $srv['title'] }}" {{ (old('service') == $srv['title'] || $defaultService == $srv['title'] || $defaultService == $slug) ? 'selected' : '' }}>
                    {{ $srv['title'] }} ({{ $srv['badge'] }})
                </option>
            @endforeach
            <option value="Multi-modal Freight Logistics" {{ old('service') == 'Multi-modal Freight Logistics' ? 'selected' : '' }}>Multi-modal Freight Logistics</option>
            <option value="Other Logistics Inquiry" {{ old('service') == 'Other Logistics Inquiry' ? 'selected' : '' }}>Other Logistics Inquiry</option>
        </select>
        @error('service')
            <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <!-- Shipment Origin -->
        <div>
            <label for="{{ $formId }}-origin" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                Shipment From (Origin)
            </label>
            <input type="text" 
                   name="shipment_from" 
                   id="{{ $formId }}-origin" 
                   placeholder="e.g. Mundra Port / Ahmedabad ICD" 
                   value="{{ old('shipment_from') }}"
                   class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 text-sm text-slate-900 placeholder:text-slate-400 bg-white transition-all shadow-sm">
            @error('shipment_from')
                <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>

        <!-- Shipment Destination -->
        <div>
            <label for="{{ $formId }}-destination" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
                Shipment To (Destination)
            </label>
            <input type="text" 
                   name="shipment_to" 
                   id="{{ $formId }}-destination" 
                   placeholder="e.g. Dubai / Hamburg / New York" 
                   value="{{ old('shipment_to') }}"
                   class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 text-sm text-slate-900 placeholder:text-slate-400 bg-white transition-all shadow-sm">
            @error('shipment_to')
                <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Message / Cargo Specifications -->
    <div>
        <label for="{{ $formId }}-message" class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1.5">
            Cargo Details / Special Instructions
        </label>
        <textarea name="message" 
                  id="{{ $formId }}-message" 
                  rows="{{ $isModal ? '3' : '3' }}" 
                  placeholder="Estimated weight, volume (CBM / FCL / LCL), container type, commodity, readiness date..." 
                  class="w-full px-3.5 py-2.5 rounded-lg border border-slate-300 focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 text-sm text-slate-900 placeholder:text-slate-400 bg-white transition-all shadow-sm">{{ old('message') }}</textarea>
        @error('message')
            <p class="text-xs text-rose-500 mt-1 font-medium">{{ $message }}</p>
        @enderror
    </div>

    <!-- Privacy Consent Note & Button -->
    <div class="pt-2">
        <button type="submit" 
                :disabled="submitting" 
                class="w-full py-3.5 px-6 rounded-xl font-bold text-sm tracking-wide uppercase bg-gradient-to-r from-[#081F3D] to-[#1261A0] text-white hover:from-[#0B274C] hover:to-[#0284C7] shadow-lg hover:shadow-xl active:scale-[0.99] transition-all flex items-center justify-center gap-2 group disabled:opacity-75 disabled:cursor-not-allowed">
            <span x-show="!submitting" class="flex items-center gap-2">
                <span>Get a Free Quote</span>
                <svg class="w-4 h-4 text-amber-400 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                </svg>
            </span>
            <span x-show="submitting" class="flex items-center gap-2" style="display: none;">
                <svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Processing Request...
            </span>
        </button>

        <p class="text-[11px] text-slate-500 text-center mt-2.5">
            🔒 Your cargo specifications are kept strictly confidential. No spam guaranteed.
        </p>
    </div>
</form>
