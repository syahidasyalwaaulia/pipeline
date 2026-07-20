<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-slate-800 leading-tight">
            {{ __('Edit Lead') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('leads.update', $lead) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="customer_id" :value="__('Customer')" />
                            <select id="customer_id" name="customer_id" class="block mt-1 w-full rounded-lg border-slate-200 bg-white/80 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="">{{ __('Select customer') }}</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}" @selected((string) old('customer_id', $lead->customer_id) === (string) $customer->id)>{{ $customer->company_name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('customer_id')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="assigned_to" :value="__('Assigned To')" />
                            <select id="assigned_to" name="assigned_to" class="block mt-1 w-full rounded-lg border-slate-200 bg-white/80 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="">{{ __('Select user') }}</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" @selected((string) old('assigned_to', $lead->assigned_to) === (string) $user->id)>{{ $user->name }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('assigned_to')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="stage" :value="__('Stage')" />
                            <select id="stage" name="stage" class="block mt-1 w-full rounded-lg border-slate-200 bg-white/80 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                @foreach ($stageLabels as $value => $label)
                                    <option value="{{ $value }}" @selected(old('stage', $lead->stage) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('stage')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="potential_value" :value="__('Potential Value')" />
                            <x-text-input id="potential_value" name="potential_value" class="block mt-1 w-full" type="number" step="0.01" :value="old('potential_value', $lead->potential_value)" />
                            <x-input-error :messages="$errors->get('potential_value')" class="mt-2" />
                        </div>

                        <div id="closing-reason-section" style="display: {{ old('stage', $lead->stage) === 'lost' ? 'block' : 'none' }};">
                            <x-input-label for="closing_reason" :value="__('Closing Reason (Lost only)')" />
                            <textarea id="closing_reason" name="closing_reason" class="block mt-1 w-full rounded-lg border-slate-200 bg-white/80 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" rows="3">{{ old('closing_reason', $lead->closing_reason) }}</textarea>
                            <x-input-error :messages="$errors->get('closing_reason')" class="mt-2" />
                        </div>

                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                const stageSelect = document.getElementById('stage');
                                const closingSection = document.getElementById('closing-reason-section');
                                
                                function toggleClosingReason() {
                                    if (stageSelect.value === 'lost') {
                                        closingSection.style.display = 'block';
                                    } else {
                                        closingSection.style.display = 'none';
                                    }
                                }
                                
                                toggleClosingReason();
                                stageSelect.addEventListener('change', toggleClosingReason);
                            });
                        </script>

                        <div>
                            <x-input-label for="notes" :value="__('Notes')" />
                            <textarea id="notes" name="notes" class="block mt-1 w-full rounded-lg border-slate-200 bg-white/80 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" rows="3">{{ old('notes', $lead->notes) }}</textarea>
                            <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('leads.show', $lead) }}" class="text-sm font-semibold text-slate-500 hover:text-slate-700">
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
