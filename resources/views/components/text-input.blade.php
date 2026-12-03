@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'bg-slate-950 border-slate-800 text-white placeholder-slate-500 focus:border-amber-500 focus:ring-amber-500 rounded-lg shadow-sm']) }}>
