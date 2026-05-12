<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Unggul Marketplace</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .profile-card {
            transition: 0.3s ease;
        }

        .profile-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800">

    @include('layouts.navbar')

    <main class="container mx-auto px-6 py-10">

        <div class="max-w-6xl mx-auto">

            <!-- HERO PROFILE -->
            <div
                class="relative overflow-hidden bg-gradient-to-r from-[#427AB5] to-[#35689c] rounded-[2.5rem] p-10 shadow-2xl mb-8">

                <!-- Background Circle -->
                <div class="absolute -top-20 -right-20 w-72 h-72 bg-white/10 rounded-full">
                </div>

                <div class="absolute -bottom-20 -left-20 w-72 h-72 bg-white/5 rounded-full">
                </div>

                <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-10">

                    <!-- Profile -->
                    <div class="flex items-center gap-6">

                        <div
                            class="w-28 h-28 rounded-full bg-white/20 backdrop-blur-md border-4 border-white/30 flex items-center justify-center shadow-xl">
                            <i class="fa-solid fa-user text-white text-5xl"></i>
                        </div>

                        <div class="text-white">

                            <p class="uppercase tracking-[4px] text-xs font-semibold text-blue-100 mb-2">
                                Profil Pengguna
                            </p>

                            <h1 class="text-4xl font-extrabold mb-2">
                                {{ Auth::user()->name }}
                            </h1>

                            <p class="text-blue-100 text-sm">
                                {{ Auth::user()->email }}
                            </p>

                            <div class="mt-5 flex flex-wrap gap-3">

                                <a href="{{ route('profile.edit') }}"
                                    class="bg-white text-[#427AB5] px-5 py-3 rounded-2xl font-semibold text-sm hover:bg-slate-100 transition shadow-lg">
                                    <i class="fa-solid fa-gear mr-2"></i>
                                    Edit Profil
                                </a>

                                @if (Auth::user()->role === 'admin')
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="bg-white/10 border border-white/20 text-white px-5 py-3 rounded-2xl font-semibold text-sm hover:bg-white/20 transition">
                                        <i class="fa-solid fa-chart-line mr-2"></i>
                                        Dashboard Admin
                                    </a>
                                @endif

                            </div>

                        </div>
                    </div>

                    <!-- Stats -->
                    <div class="gap-4 w-full lg:w-auto">
                        <div
                            class="bg-white/10 backdrop-blur-md border border-white/10 rounded-3xl p-6 text-center min-w-[160px]">
                            <div
                                class="w-14 h-14 mx-auto bg-white/20 rounded-2xl flex items-center justify-center mb-4">
                                <i class="fa-solid fa-bag-shopping text-white text-xl"></i>
                            </div>

                            <h3 class="text-3xl font-extrabold text-white">
                                0
                            </h3>

                            <p class="text-blue-100 text-sm mt-1">
                                Total Pesanan
                            </p>
                        </div>
                    </div>

                </div>
            </div>

            <!-- CONTENT -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                <!-- Informasi -->
                <div class="profile-card lg:col-span-2 bg-white rounded-[2rem] p-8 shadow-sm border border-slate-100">

                    <div class="flex items-center gap-3 mb-8">

                        <div class="w-12 h-12 rounded-2xl bg-[#427AB5]/10 flex items-center justify-center">
                            <i class="fa-solid fa-address-card text-[#427AB5]"></i>
                        </div>

                        <div>
                            <h2 class="text-2xl font-bold text-slate-800">
                                Informasi Akun
                            </h2>

                            <p class="text-slate-400 text-sm">
                                Detail akun pengguna marketplace
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                        <div class="bg-slate-50 rounded-2xl p-5">
                            <p class="text-xs uppercase tracking-widest font-bold text-slate-400 mb-2">
                                Nama Lengkap
                            </p>

                            <h3 class="text-lg font-bold text-slate-700">
                                {{ Auth::user()->name }}
                            </h3>
                        </div>

                        <div class="bg-slate-50 rounded-2xl p-5">
                            <p class="text-xs uppercase tracking-widest font-bold text-slate-400 mb-2">
                                Email
                            </p>

                            <h3 class="text-lg font-bold text-slate-700">
                                {{ Auth::user()->email }}
                            </h3>
                        </div>

                        <div class="bg-slate-50 rounded-2xl p-5">
                            <p class="text-xs uppercase tracking-widest font-bold text-slate-400 mb-2">
                                Role
                            </p>

                            <h3 class="text-lg font-bold text-slate-700 capitalize">
                                {{ Auth::user()->role }}
                            </h3>
                        </div>

                        <div class="bg-slate-50 rounded-2xl p-5">
                            <p class="text-xs uppercase tracking-widest font-bold text-slate-400 mb-2">
                                Bergabung
                            </p>

                            <h3 class="text-lg font-bold text-slate-700">
                                {{ Auth::user()->created_at->format('d M Y') }}
                            </h3>
                        </div>

                    </div>
                </div>

                <!-- Aktivitas -->
                <div class="profile-card bg-white rounded-[2rem] p-8 shadow-sm border border-slate-100">

                    <div class="flex items-center gap-3 mb-8">

                        <div class="w-12 h-12 rounded-2xl bg-[#427AB5]/10 flex items-center justify-center">
                            <i class="fa-solid fa-clock-rotate-left text-[#427AB5]"></i>
                        </div>

                        <div>
                            <h2 class="text-xl font-bold text-slate-800">
                                Aktivitas
                            </h2>

                            <p class="text-slate-400 text-sm">
                                Aktivitas terbaru akun
                            </p>
                        </div>
                    </div>

                    <div class="space-y-4">

                        <div class="flex items-start gap-4 p-4 bg-slate-50 rounded-2xl">
                            <div class="w-10 h-10 rounded-xl bg-[#427AB5]/10 flex items-center justify-center">
                                <i class="fa-solid fa-user-check text-[#427AB5]"></i>
                            </div>

                            <div>
                                <h4 class="font-semibold text-slate-700">
                                    Login Berhasil
                                </h4>

                                <p class="text-sm text-slate-400">
                                    Selamat datang kembali di marketplace.
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 p-4 bg-slate-50 rounded-2xl">
                            <div class="w-10 h-10 rounded-xl bg-[#427AB5]/10 flex items-center justify-center">
                                <i class="fa-solid fa-cart-plus text-[#427AB5]"></i>
                            </div>

                            <div>
                                <h4 class="font-semibold text-slate-700">
                                    Belum Ada Order
                                </h4>

                                <p class="text-sm text-slate-400">
                                    Aktivitas pembelian akan muncul di sini.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('layouts.footer')

</body>

</html>
