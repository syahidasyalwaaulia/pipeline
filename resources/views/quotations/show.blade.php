<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-slate-800 leading-tight">
                    {{ __('Quotation Detail') }}
                </h2>
                <p class="text-sm text-slate-500">Pantau item, status, dan log pengiriman.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('quotations.edit', $quotation) }}" class="btn btn-primary">
                    {{ __('Edit') }}
                </a>
                <a href="{{ route('quotations.pdf', $quotation) }}" class="btn btn-secondary">
                    {{ __('Download PDF') }}
                </a>
                @can('delete', $quotation)
                    <form method="POST" action="{{ route('quotations.destroy', $quotation) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">
                            {{ __('Delete') }}
                        </button>
                    </form>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-auth-session-status class="mb-4" :status="session('status')" />
            <x-input-error :messages="$errors->get('items')" class="mb-4" />
            <x-input-error :messages="$errors->get('email')" class="mb-4" />
            <x-input-error :messages="$errors->get('status')" class="mb-4" />

            <div class="card">
                <div class="card-body">
                    @php($statusClasses = [
                        'draft' => 'badge',
                        'sent' => 'badge badge-sky',
                        'pending_approval' => 'badge badge-amber',
                        'accepted' => 'badge badge-emerald',
                        'rejected' => 'badge badge-rose',
                    ])
                    <dl class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('Number') }}</dt>
                            <dd class="text-base font-semibold text-slate-800">{{ $quotation->quotation_number }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('Customer') }}</dt>
                            <dd class="text-base font-semibold text-slate-800">{{ $quotation->customer?->company_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('Status') }}</dt>
                            <dd class="text-base font-semibold text-slate-800">
                                <span class="{{ $statusClasses[$quotation->status] ?? 'badge' }}">
                                    {{ $quotation->status }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('Valid Until') }}</dt>
                            <dd class="text-base font-semibold text-slate-800">{{ $quotation->valid_until?->format('d M Y') }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('Payment Term') }}</dt>
                            <dd class="text-base font-semibold text-slate-800">{{ $quotation->payment_term }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('Delivery Estimate') }}</dt>
                            <dd class="text-base font-semibold text-slate-800">{{ $quotation->delivery_estimate }}</dd>
                        </div>
                        <div class="sm:col-span-3">
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('Remarks') }}</dt>
                            <dd class="text-base font-semibold text-slate-800 whitespace-pre-line">{{ $quotation->remarks ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="card">
                <div class="card-body space-y-5">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-semibold text-slate-800">{{ __('Quotation Items') }}</h3>
                    </div>

                    <form method="POST" action="{{ route('quotations.items.store', $quotation) }}" class="grid gap-4 md:grid-cols-6">
                        @csrf
                        <div class="sm:col-span-2">
                            <x-input-label for="product_name" :value="__('Product Name')" />
                            <x-text-input id="product_name" name="product_name" class="block mt-1 w-full" type="text" :value="old('product_name')" required />
                            <x-input-error :messages="$errors->get('product_name')" class="mt-2" />
                        </div>
                        <div class="sm:col-span-2">
                            <x-input-label for="description" :value="__('Description')" />
                            <x-text-input id="description" name="description" class="block mt-1 w-full" type="text" :value="old('description')" />
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="qty" :value="__('Qty')" />
                            <x-text-input id="qty" name="qty" class="block mt-1 w-full" type="number" min="1" :value="old('qty', 1)" required />
                            <x-input-error :messages="$errors->get('qty')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="unit_price" :value="__('Unit Price')" />
                            <x-text-input id="unit_price" name="unit_price" class="block mt-1 w-full" type="number" step="0.01" :value="old('unit_price')" required />
                            <x-input-error :messages="$errors->get('unit_price')" class="mt-2" />
                        </div>
                        <div>
                            <x-input-label for="discount" :value="__('Discount (Nominal Rupiah)')" />
                            <x-text-input id="discount" name="discount" class="block mt-1 w-full" type="number" step="0.01" :value="old('discount', 0)" />
                            <x-input-error :messages="$errors->get('discount')" class="mt-2" />
                        </div>
                        <div class="md:col-span-6 flex justify-end">
                            <x-primary-button>
                                {{ __('Add Item') }}
                            </x-primary-button>
                        </div>
                    </form>

                    <div class="overflow-x-auto">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Description</th>
                                    <th>Qty</th>
                                    <th>Unit Price</th>
                                    <th>Discount</th>
                                    <th>Total</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="text-sm text-slate-700">
                                @forelse ($quotation->items as $item)
                                    <tr>
                                        <td>{{ $item->product_name }}</td>
                                        <td>{{ $item->description }}</td>
                                        <td>{{ $item->qty }}</td>
                                        <td>{{ 'Rp '.number_format($item->unit_price, 0, ',', '.') }}</td>
                                        <td>{{ 'Rp '.number_format($item->discount, 0, ',', '.') }}</td>
                                        <td>{{ 'Rp '.number_format($item->total, 0, ',', '.') }}</td>
                                        <td class="text-right space-x-2">
                                            <a href="{{ route('quotations.items.edit', [$quotation, $item]) }}" class="btn btn-outline">
                                                {{ __('Edit') }}
                                            </a>
                                            <form class="inline" method="POST" action="{{ route('quotations.items.destroy', [$quotation, $item]) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger">
                                                    {{ __('Delete') }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="py-6 text-center text-slate-500">
                                            {{ __('No items yet.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <form method="POST" action="{{ route('quotations.update', $quotation) }}" class="grid md:grid-cols-3 gap-4">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="customer_id" value="{{ $quotation->customer_id }}">
                        <input type="hidden" name="lead_id" value="{{ $quotation->lead_id }}">
                        <input type="hidden" name="valid_until" value="{{ $quotation->valid_until?->format('Y-m-d') }}">
                        <input type="hidden" name="payment_term" value="{{ $quotation->payment_term }}">
                        <input type="hidden" name="delivery_estimate" value="{{ $quotation->delivery_estimate }}">
                        <input type="hidden" name="remarks" value="{{ $quotation->remarks }}">
                        
                        <div></div>
                        <div class="space-y-2">
                            <x-input-label for="tax_total" :value="__('Tax (Nominal Rupiah)')" />
                            <x-text-input id="tax_total" name="tax_total" class="block w-full" type="number" step="0.01" :value="old('tax_total', $quotation->tax_total)" />
                            <x-input-error :messages="$errors->get('tax_total')" />
                        </div>
                        <div class="text-sm text-slate-700 space-y-1">
                            <div class="flex justify-between">
                                <span>Subtotal</span>
                                <span>{{ 'Rp '.number_format($quotation->subtotal, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Discount</span>
                                <span>{{ 'Rp '.number_format($quotation->discount_total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Tax</span>
                                <span>{{ 'Rp '.number_format($quotation->tax_total, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between font-semibold text-slate-900">
                                <span>Grand Total</span>
                                <span>{{ 'Rp '.number_format($quotation->grand_total, 0, ',', '.') }}</span>
                            </div>
                            <div class="pt-2">
                                <x-primary-button type="submit">{{ __('Update Tax & Recalculate') }}</x-primary-button>
                            </div>
                        </div>
                    </form>

                    <div class="flex flex-wrap gap-2">
                        <form method="POST" action="{{ route('quotations.send', $quotation) }}">
                            @csrf
                            <x-primary-button>
                                {{ __('Send Quotation') }}
                            </x-primary-button>
                        </form>
                        @if ($quotation->status === 'pending_approval' && Auth::user()->role === 'admin')
                            <form method="POST" action="{{ route('quotations.approve', $quotation) }}">
                                @csrf
                                <x-primary-button>
                                    {{ __('Approve & Send') }}
                                </x-primary-button>
                            </form>
                        @endif
                        @if (Auth::user()->role === 'admin')
                            <form method="POST" action="{{ route('quotations.accept', $quotation) }}">
                                @csrf
                                <x-primary-button>
                                    {{ __('Accept') }}
                                </x-primary-button>
                            </form>
                        @endif
                    </div>

                    @if (Auth::user()->role === 'admin')
                        <form method="POST" action="{{ route('quotations.reject', $quotation) }}" class="grid gap-2 sm:grid-cols-3">
                            @csrf
                            <div class="sm:col-span-2">
                                <x-input-label for="reject_reason" :value="__('Reject Reason')" />
                                <x-text-input id="reject_reason" name="reason" class="block mt-1 w-full" type="text" :value="old('reason')" />
                                <x-input-error :messages="$errors->get('reason')" class="mt-2" />
                            </div>
                            <div class="flex items-end">
                                <x-primary-button>
                                    {{ __('Reject') }}
                                </x-primary-button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-body space-y-2">
                    <h3 class="text-lg font-semibold text-slate-800">{{ __('Approval History') }}</h3>
                    <div class="divide-y divide-slate-200">
                        @forelse ($quotation->approvals as $approval)
                            <div class="py-3 flex flex-col gap-2 text-sm sm:flex-row sm:items-center sm:justify-between">
                                <span class="font-semibold text-slate-700">{{ $approval->status }}</span>
                                <span class="text-slate-600">{{ $approval->approver?->name ?? '-' }}</span>
                                <span class="text-slate-500">{{ $approval->created_at->format('d M Y H:i') }}</span>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">{{ __('No approvals yet.') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body space-y-2">
                    <h3 class="text-lg font-semibold text-slate-800">{{ __('Email Logs') }}</h3>
                    <div class="divide-y divide-slate-200">
                        @forelse ($quotation->emailLogs as $log)
                            <div class="py-3 flex flex-col gap-2 text-sm sm:flex-row sm:items-center sm:justify-between">
                                <span class="font-semibold text-slate-700">{{ $log->recipient_email }}</span>
                                <span class="text-slate-600">{{ $log->status }}</span>
                                <span class="text-slate-500">{{ $log->sent_at?->format('d M Y H:i') ?? '-' }}</span>
                            </div>
                        @empty
                            <p class="text-sm text-slate-500">{{ __('No emails sent yet.') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
