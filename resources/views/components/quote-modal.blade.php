<!-- Global Request a Quote Modal Dialog -->
<div x-data
     x-show="$store.quoteModal.isOpen"
     x-cloak
     @keydown.escape.window="$store.quoteModal.close()"
     class="fixed inset-0 z-50 overflow-y-auto"
     aria-labelledby="modal-title" 
     role="dialog" 
     aria-modal="true"
     style="display: none;">

    <!-- Backdrop with blur -->
    <div x-show="$store.quoteModal.isOpen"
         x-transition:enter="ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="$store.quoteModal.close()"
         class="fixed inset-0 bg-slate-950/75 backdrop-blur-sm transition-opacity"></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-6">
        <div x-show="$store.quoteModal.isOpen"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             @click.away="$store.quoteModal.close()"
             class="relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl border border-slate-100">

            <!-- Modal Header -->
            <div class="bg-[#081F3D] px-6 py-5 text-white flex items-center justify-between border-b-2 border-amber-500">
                <div>
                    <span class="text-[11px] font-bold tracking-widest uppercase text-amber-400">Jeevit International</span>
                    <h3 class="text-xl font-bold font-heading" id="modal-title">Request a Freight Quote</h3>
                    <p class="text-xs text-slate-300 mt-0.5">Customized air, ocean, and surface rates for your shipment.</p>
                </div>
                <button type="button" 
                        @click="$store.quoteModal.close()" 
                        class="rounded-lg p-1.5 text-slate-300 hover:text-white hover:bg-slate-800 transition-colors focus:outline-none focus:ring-2 focus:ring-amber-500" 
                        aria-label="Close modal">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <!-- Modal Body -->
            <div class="px-6 py-6 bg-slate-50/50">
                @include('components.quote-form', [
                    'formId' => 'modal-freight-quote-form',
                    'defaultService' => '',
                    'isModal' => true
                ])
            </div>
        </div>
    </div>
</div>
