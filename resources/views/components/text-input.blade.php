@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'w-full rounded-lg border-slate-200 bg-white/80 px-3 py-2.5 text-sm shadow-sm placeholder-slate-400 focus:border-indigo-500 focus:ring-indigo-500 focus:ring-2 focus:ring-offset-1 disabled:bg-slate-100 disabled:text-slate-500']) }}>
