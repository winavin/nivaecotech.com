@props([
    'sidebar' => false,
])

<a {{ $attributes->merge(['class' => 'flex items-center gap-2.5 font-bold text-lg text-slate-800 dark:text-white group']) }}>
    <img src="{{ asset('images/Logo.svg') }}" alt="Logo" class="h-8 w-auto transition-transform group-hover:scale-105">
    <div class="flex flex-col leading-none">
        <span class="font-black text-base uppercase tracking-wide text-slate-900 dark:text-white">Niva Ecotech</span>
        <span class="text-[10px] font-medium tracking-wide text-slate-500 dark:text-slate-400">Committed to ecological revolution</span>
    </div>
</a>
