@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'rounded-xl border border-teal-500/30 bg-teal-950/40 px-4 py-3 text-sm font-medium text-teal-100']) }}>
        {{ $status }}
    </div>
@endif
