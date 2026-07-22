<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-slate-800 leading-tight">
                    {{ __('Product Detail') }}
                </h2>
                <p class="text-sm text-slate-500">Informasi lengkap produk.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                @can('update', $product)
                    <a href="{{ route('products.edit', $product) }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-indigo-600 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                        {{ __('Edit') }}
                    </a>
                @endcan
                @can('delete', $product)
                    <form method="POST" action="{{ route('products.destroy', $product) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-rose-600 text-sm font-semibold text-white shadow-sm hover:bg-rose-500" onclick="return confirm('Hapus produk ini? Tindakan ini tidak dapat dibatalkan.')">
                            {{ __('Delete') }}
                        </button>
                    </form>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <div class="card">
                <div class="card-body">
                    <dl class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('Name') }}</dt>
                            <dd class="text-base font-semibold text-slate-800">{{ $product->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('Category') }}</dt>
                            <dd class="text-base font-semibold text-slate-800">{{ $product->category }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('Status') }}</dt>
                            <dd class="text-base font-semibold text-slate-800">
                                <span class="px-2 py-1 rounded text-xs {{ $product->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($product->status) }}
                                </span>
                            </dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('Description') }}</dt>
                            <dd class="text-base font-semibold text-slate-800 whitespace-pre-line">{{ $product->description ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="card">
                <div class="card-body space-y-2">
                    <h3 class="text-lg font-semibold text-slate-800">{{ __('Related Quotation Items') }}</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead>
                                <tr class="text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    <th class="py-2 pr-4">Quotation</th>
                                    <th class="py-2 pr-4">Qty</th>
                                    <th class="py-2 pr-4">Unit Price</th>
                                    <th class="py-2 pr-4">Discount</th>
                                    <th class="py-2 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                                @forelse ($product->quotationItems as $item)
                                    <tr>
                                        <td class="py-2 pr-4">{{ $item->quotation->quotation_number ?? '-' }}</td>
                                        <td class="py-2 pr-4">{{ $item->qty }}</td>
                                        <td class="py-2 pr-4">{{ 'Rp '.number_format($item->unit_price, 0, ',', '.') }}</td>
                                        <td class="py-2 pr-4">{{ (int)$item->discount }}%</td>
                                        <td class="py-2 text-right">
                                            @if($item->quotation)
                                                <a href="{{ route('quotations.show', $item->quotation) }}" class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                                    {{ __('View Quotation') }}
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-6 text-center text-slate-500">
                                            {{ __('No quotation items yet.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
