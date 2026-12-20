<a
    href="{{ url('/cart') }}"
    class="relative inline-flex items-center justify-center rounded-full p-2 text-slate-800 transition hover:bg-slate-100 hover:text-[#ed7e0f]"
    aria-label="Panier ({{ $count }} articles)"
>
    <i class="fa-solid fa-cart-shopping text-[18px]" aria-hidden="true"></i>
    <span class="absolute -right-0.5 -top-0.5 flex h-4 min-w-4 items-center justify-center rounded-full bg-[#ed7e0f] px-1 text-[10px] font-bold text-white">
        {{ $count }}
    </span>
</a>
