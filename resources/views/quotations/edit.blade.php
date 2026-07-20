<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-slate-800 leading-tight">
            {{ __('Edit Quotation') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('quotations.update', $quotation) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="customer_id" :value="__('Customer')" />
                            <select id="customer_id" name="customer_id" class="block mt-1 w-full rounded-lg border-slate-200 bg-white/80 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="">{{ __('Select customer') }}</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}" @selected((string) old('customer_id', $quotation->customer_id) === (string) $customer->id)>{{ $customer->company_name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('customer_id')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="lead_id" :value="__('Lead (Optional)')" />
                            <select id="lead_id" name="lead_id" class="block mt-1 w-full rounded-lg border-slate-200 bg-white/80 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">{{ __('Select lead') }}</option>
                                @foreach ($leads as $lead)
                                    <option value="{{ $lead->id }}" @selected((string) old('lead_id', $quotation->lead_id) === (string) $lead->id)>
                                        {{ $lead->customer?->company_name }} - {{ \App\Models\Lead::STAGE_LABELS[$lead->stage] ?? $lead->stage }}
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('lead_id')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="valid_until" :value="__('Valid Until')" />
                            <x-text-input id="valid_until" name="valid_until" class="block mt-1 w-full" type="date" :value="old('valid_until', $quotation->valid_until?->format('Y-m-d'))" required />
                            <x-input-error :messages="$errors->get('valid_until')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="payment_term" :value="__('Payment Term')" />
                            <x-text-input id="payment_term" name="payment_term" class="block mt-1 w-full" type="text" :value="old('payment_term', $quotation->payment_term)" required />
                            <x-input-error :messages="$errors->get('payment_term')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="delivery_estimate" :value="__('Delivery Estimate')" />
                            <x-text-input id="delivery_estimate" name="delivery_estimate" class="block mt-1 w-full" type="text" :value="old('delivery_estimate', $quotation->delivery_estimate)" required />
                            <x-input-error :messages="$errors->get('delivery_estimate')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="tax_total" :value="__('Tax (Nominal Rupiah)')" />
                            <x-text-input id="tax_total" name="tax_total" class="block mt-1 w-full" type="number" step="0.01" min="0" :value="old('tax_total', $quotation->tax_total)" />
                            <x-input-error :messages="$errors->get('tax_total')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="remarks" :value="__('Remarks')" />
                            <textarea id="remarks" name="remarks" class="block mt-1 w-full rounded-lg border-slate-200 bg-white/80 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" rows="3">{{ old('remarks', $quotation->remarks) }}</textarea>
                            <x-input-error :messages="$errors->get('remarks')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('quotations.show', $quotation) }}" class="text-sm font-semibold text-slate-500 hover:text-slate-700">
                                {{ __('Back') }}
                            </a>
                            <x-primary-button>
                                {{ __('Update') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
