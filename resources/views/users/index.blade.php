<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-slate-800 leading-tight">
                    {{ __('Users') }}
                </h2>
                <p class="text-sm text-slate-500">Kelola akses dan role pengguna.</p>
            </div>
            <a href="{{ route('users.create') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-indigo-600 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                {{ __('Create User') }}
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <x-auth-session-status class="mb-4" :status="session('status')" />
            <x-input-error :messages="$errors->get('delete')" class="mb-4" />

            <div class="card">
                <div class="card-body">
                    <div class="overflow-x-auto hidden md:block">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead>
                                <tr class="text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    <th class="py-2 pr-4">Name</th>
                                    <th class="py-2 pr-4">Email</th>
                                    <th class="py-2 pr-4">Role</th>
                                    <th class="py-2 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                                @foreach ($users as $user)
                                    <tr>
                                        <td class="py-2 pr-4">{{ $user->name }}</td>
                                        <td class="py-2 pr-4">{{ $user->email }}</td>
                                        <td class="py-2 pr-4">{{ $user->role }}</td>
                                        <td class="py-2 text-right space-x-2">
                                            <a href="{{ route('users.edit', $user) }}" class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                                {{ __('Edit') }}
                                            </a>
                                            <form class="inline" method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Hapus user ini? Tindakan ini tidak dapat dibatalkan.')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-rose-600 hover:text-rose-800 font-semibold">
                                                    {{ __('Delete') }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="md:hidden space-y-3">
                        @foreach ($users as $user)
                            <div class="border border-slate-200 rounded-2xl p-4 bg-white/80">
                                <div class="font-semibold text-slate-800">{{ $user->name }}</div>
                                <div class="text-sm text-slate-600">{{ $user->email }}</div>
                                <div class="text-xs text-slate-500 mt-1">{{ ucfirst($user->role) }}</div>
                                <div class="mt-3 flex items-center gap-2">
                                    <a href="{{ route('users.edit', $user) }}" class="btn btn-outline">{{ __('Edit') }}</a>
                                    <form class="inline" method="POST" action="{{ route('users.destroy', $user) }}" onsubmit="return confirm('Hapus user ini? Tindakan ini tidak dapat dibatalkan.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">{{ __('Delete') }}</button>
                                    </form>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-4 flex items-center justify-between text-sm text-slate-600">
                        <div>
                            @php($from = ($users->currentPage()-1)*$users->perPage()+1)
                            @php($to = min($users->total(), $users->currentPage()*$users->perPage()))
                            Menampilkan {{ $from }}–{{ $to }} dari {{ $users->total() }} data
                        </div>
                        <div>
                            {{ $users->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
