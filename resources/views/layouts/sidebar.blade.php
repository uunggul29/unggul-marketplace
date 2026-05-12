<aside
    class="w-64 min-w-[16rem] max-w-[16rem] flex-shrink-0 bg-[#427AB5] text-white hidden lg:flex flex-col sticky top-0 h-screen">

    <!-- Logo -->
    <div class="p-6 border-b border-white/10">
        <div class="flex items-center gap-3">

            <div class="w-12 h-12 bg-white/15 rounded-2xl flex items-center justify-center border border-white/10">
                <i class="fa-solid fa-layer-group text-white text-xl"></i>
            </div>

            <div>
                <h2 class="text-xl font-extrabold leading-none">
                    Admin
                </h2>

                <p class="text-blue-100 text-xs mt-1 font-medium">
                    Control Panel
                </p>
            </div>

        </div>
    </div>

    <!-- Menu -->
    <nav class="flex-1 px-4 py-6">
        <div class="space-y-2">

            <!-- Profile -->
            <a href="{{ route('admin.profile') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-2xl font-medium text-sm transition-all duration-300
                {{ Request::is('admin/profile')
                    ? 'bg-white text-[#427AB5] shadow-lg'
                    : 'text-white/80 hover:bg-white/10 hover:text-white' }}">

                <div
                    class="w-10 h-10 rounded-xl flex items-center justify-center
                    {{ Request::is('admin/profile') ? 'bg-[#427AB5]/10' : 'bg-white/10' }}">

                    <i class="fa-solid fa-user text-sm"></i>
                </div>

                <span>Profil</span>
            </a>

            <!-- Dashboard -->
            <a href="{{ route('admin.dashboard') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-2xl font-medium text-sm transition-all duration-300
                {{ Request::is('admin/dashboard') || Request::is('admin')
                    ? 'bg-white text-[#427AB5] shadow-lg'
                    : 'text-white/80 hover:bg-white/10 hover:text-white' }}">

                <div
                    class="w-10 h-10 rounded-xl flex items-center justify-center
                    {{ Request::is('admin/dashboard') || Request::is('admin') ? 'bg-[#427AB5]/10' : 'bg-white/10' }}">

                    <i class="fa-solid fa-chart-pie text-sm"></i>
                </div>

                <span>Dashboard</span>
            </a>

            <!-- Katalog -->
            <a href="{{ route('admin.catalog') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-2xl font-medium text-sm transition-all duration-300
                {{ Request::is('admin/catalog')
                    ? 'bg-white text-[#427AB5] shadow-lg'
                    : 'text-white/80 hover:bg-white/10 hover:text-white' }}">

                <div
                    class="w-10 h-10 rounded-xl flex items-center justify-center
                    {{ Request::is('admin/catalog') ? 'bg-[#427AB5]/10' : 'bg-white/10' }}">

                    <i class="fa-solid fa-box-open text-sm"></i>
                </div>

                <span>Katalog</span>
            </a>

            <!-- Kategori -->
            <a href="{{ route('admin.category') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-2xl font-medium text-sm transition-all duration-300
    {{ Request::is('admin/category*')
        ? 'bg-white text-[#427AB5] shadow-lg'
        : 'text-white/80 hover:bg-white/10 hover:text-white' }}">

                <div
                    class="w-10 h-10 rounded-xl flex items-center justify-center
        {{ Request::is('admin/category*') ? 'bg-[#427AB5]/10' : 'bg-white/10' }}">
                    <i class="fa-solid fa-tags text-sm"></i>
                </div>

                <span>Kategori</span>
            </a>

            <!-- Pengguna -->
            <a href="{{ route('admin.users') }}"
                class="flex items-center gap-3 px-4 py-3 rounded-2xl font-medium text-sm transition-all duration-300
    {{ Request::is('admin/users*')
        ? 'bg-white text-[#427AB5] shadow-lg'
        : 'text-white/80 hover:bg-white/10 hover:text-white' }}">

                <div
                    class="w-10 h-10 rounded-xl flex items-center justify-center
        {{ Request::is('admin/users*') ? 'bg-[#427AB5]/10' : 'bg-white/10' }}">
                    <i class="fa-solid fa-users text-sm"></i>
                </div>
                <span>Pengguna</span>
            </a>

        </div>
    </nav>

    <!-- Logout -->
    <div class="p-4 border-t border-white/10">

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                class="w-full flex items-center justify-center gap-2 bg-white/10 hover:bg-red-500 text-white py-3 rounded-2xl text-sm font-semibold transition-all duration-300">
                <i class="fa-solid fa-right-from-bracket text-sm"></i>
                <span>Keluar</span>
            </button>
        </form>

    </div>

</aside>
