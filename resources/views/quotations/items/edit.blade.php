<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-slate-800 leading-tight">
            {{ __('Edit Quotation Item') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="card">
                <div class="card-body">
                    <form method="POST" action="{{ route('quotations.items.update', [$quotation, $item]) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <div>
                            <x-input-label for="product_id" :value="__('Product')" />
                            <select id="product_id" name="product_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="">-- Select Product --</option>
                                @foreach ($products as $product)
                                    <option value="{{ $product->id }}" {{ old('product_id', $item->product_id) == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }} ({{ $product->category }})
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('product_id')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="description" :value="__('Description')" />
                            <x-text-input id="description" name="description" class="block mt-1 w-full" type="text" :value="old('description', $item->description)" />
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="qty" :value="__('Qty')" />
                            <x-text-input id="qty" name="qty" class="block mt-1 w-full" type="number" min="1" :value="old('qty', $item->qty)" required />
                            <x-input-error :messages="$errors->get('qty')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="unit_price" :value="__('Unit Price')" />
                            <x-text-input id="unit_price" name="unit_price" class="block mt-1 w-full" type="number" step="0.01" :value="old('unit_price', $item->unit_price)" required />
                            <x-input-error :messages="$errors->get('unit_price')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="discount" :value="__('Discount (%)')" />
                            <x-text-input id="discount" name="discount" class="block mt-1 w-full" type="number" step="1" min="1" max="100" :value="old('discount', $item->discount)" />
                            <x-input-error :messages="$errors->get('discount')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-end gap-4">
                            <a href="{{ route('quotations.show', $quotation) }}" class="text-sm font-semibold text-slate-500 hover:text-slate-700">
                                {{ __('Back') }}
                            </a>
                            <x-primary-button>
                                {{ __('Update Item') }}
                            </x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
