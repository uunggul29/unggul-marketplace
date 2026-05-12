<nav class="sticky top-0 z-50 bg-[#427AB5] shadow-md">
    <div class="container mx-auto px-6 py-4 flex justify-between items-center">

        <a href="/" class="flex items-center gap-3">
            <div
                class="w-14 h-14 bg-[#427AB5] rounded-2xl flex items-center justify-center mx-auto mb-4 border-2 border-white shadow-lg">
                <svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='white' class="w-7 h-7">
                    <path
                        d='M19 7h-3V6a4 4 0 0 0-8 0v1H5a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2zm-9-1a2 2 0 0 1 4 0v1h-4V6zm9 14H5V9h14v11z' />
                </svg>
            </div>
            <div>
                <h1 class="text-lg font-bold text-white leading-none">
                    Unggul<span class="text-slate-200">.</span>
                </h1>
                <p class="text-[10px] uppercase tracking-widest text-slate-100">
                    Marketplace
                </p>
            </div>
        </a>

        <div class="flex items-center gap-3">

            <a href="{{ route('home') }}"
                class="text-xs font-semibold px-4 py-2 rounded-lg transition flex items-center gap-2
                {{ Request::is('/') ? 'bg-white text-[#427AB5] shadow-sm' : 'text-white hover:bg-white/10' }}">
                <i class="fa-solid fa-house"></i>
                <span>Beranda</span>
            </a>

            <a href="{{ route('catalog') }}"
                class="text-xs font-semibold px-4 py-2 rounded-lg transition flex items-center gap-2
                {{ Request::is('catalog*') ? 'bg-white text-[#427AB5] shadow-sm' : 'text-white hover:bg-white/10' }}">
                <i class="fa-solid fa-store"></i>
                <span>Katalog</span>
            </a>

            <a href="{{ route('about') }}"
                class="text-xs font-semibold px-4 py-2 rounded-lg transition flex items-center gap-2
                {{ Request::is('about*') ? 'bg-white text-[#427AB5] shadow-sm' : 'text-white hover:bg-white/10' }}">
                <i class="fa-solid fa-circle-info"></i>
                <span>Tentang Kami</span>
            </a>

            <div class="h-6 w-[1px] bg-white/20 mx-2 hidden md:block"></div>

            @auth
                <a href="{{ route('profile.index') }}"
                    class="text-xs font-semibold px-4 py-2 rounded-lg transition flex items-center gap-2
                    {{ Request::is('profile*') ? 'bg-white text-[#427AB5] shadow-sm' : 'text-white hover:bg-white/10' }}">
                    <i class="fa-solid fa-user"></i>
                    <span>Profil</span>
                </a>

                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}"
                        class="hidden sm:block bg-white text-[#427AB5] text-xs font-semibold px-4 py-2 rounded-lg hover:bg-slate-100 transition">
                        Admin
                    </a>
                @endif

                <form method="POST" action="{{ route('logout') }}" class="inline">
                    @csrf
                    <button type="submit"
                        class="text-white text-xs font-semibold px-4 py-2 rounded-lg hover:bg-white/10 transition flex items-center gap-2">
                        <i class="fa-solid fa-right-from-bracket text-red-300"></i>
                        <span class="hidden md:inline">Keluar</span>
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}"
                    class="bg-white text-[#427AB5] text-xs font-semibold px-4 py-2 rounded-lg hover:bg-slate-100 transition">
                    Masuk
                </a>
            @endauth

            <a href="{{ route('cart.index') }}"
                class="relative p-3 rounded-xl transition ml-2 inline-flex items-center justify-center
                {{ Request::is('cart*') ? 'bg-white text-[#427AB5] shadow-sm' : 'bg-white/20 text-white hover:bg-white/30' }}">
                <i class="fa-solid fa-basket-shopping"></i>

                <span
                    class="absolute -top-1 -right-1 text-[10px] font-bold w-5 h-5 flex items-center justify-center rounded-full border border-white
                    {{ Request::is('cart*') ? 'bg-[#427AB5] text-white' : 'bg-white text-[#427AB5]' }}">
                    {{ auth()->check() ? auth()->user()->carts()->sum('quantity') : 0 }}
                </span>

            </a>
        </div>
    </div>
</nav>
