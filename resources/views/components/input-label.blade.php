@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-xs text-slate-300']) }}>
    {{ $value ?? $slot }}
</label>
