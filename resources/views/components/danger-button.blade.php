<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-xl border border-rose-500/50 bg-rose-600/90 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-rose-900/20 transition hover:bg-rose-500 focus:outline-none focus:ring-2 focus:ring-rose-400/40 disabled:opacity-40']) }}>
    {{ $slot }}
</button>
