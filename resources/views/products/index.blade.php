@use(App\Models\Product)
<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-slate-800 leading-tight">
                    {{ __('Products') }}
                </h2>
                <p class="text-sm text-slate-500">Kelola data produk dan statusnya.</p>
            </div>
            @can('create', Product::class)
                <a href="{{ route('products.create') }}" class="btn btn-primary">
                    {{ __('Create Product') }}
                </a>
            @endcan
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-auth-session-status class="mb-4" :status="session('status')" />
        </div>
    </div>
</x-app-layout>
