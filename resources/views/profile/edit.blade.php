<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - Unggul Marketplace</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .card-hover {
            transition: 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-4px);
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800">

    @include('layouts.navbar')

    <main class="container mx-auto px-6 py-10">

        <div class="max-w-5xl mx-auto space-y-8">

            <!-- HEADER -->
            <div
                class="relative overflow-hidden bg-gradient-to-r from-[#427AB5] to-[#35689c] rounded-[2.5rem] p-10 shadow-2xl">

                <div class="absolute -right-16 -top-16 w-64 h-64 bg-white/10 rounded-full">
                </div>

                <div class="absolute -left-16 -bottom-16 w-64 h-64 bg-white/5 rounded-full">
                </div>

                <div class="relative z-10 flex items-center gap-6">

                    <div
                        class="w-24 h-24 rounded-full bg-white/20 border-4 border-white/20 flex items-center justify-center text-white text-4xl font-extrabold shadow-xl">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>

                    <div class="text-white">

                        <p class="uppercase tracking-[4px] text-xs font-semibold text-blue-100 mb-2">
                            Pengaturan Akun
                        </p>

                        <h1 class="text-4xl font-extrabold mb-2">
                            Edit Profil
                        </h1>

                        <p class="text-blue-100 text-sm">
                            Kelola informasi akun dan keamanan Anda dengan mudah.
                        </p>

                    </div>

                </div>
            </div>

            <!-- GRID -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                <!-- PROFILE -->
                <div class="card-hover bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm">

                    <div class="flex items-center gap-3 mb-8">

                        <div class="w-12 h-12 rounded-2xl bg-[#427AB5]/10 flex items-center justify-center">
                            <i class="fa-solid fa-address-card text-[#427AB5]"></i>
                        </div>

                        <div>
                            <h2 class="text-2xl font-bold">
                                Informasi Profil
                            </h2>

                            <p class="text-slate-400 text-sm">
                                Perbarui data profil akun Anda
                            </p>
                        </div>

                    </div>

                    <form method="POST" action="{{ route('profile.update') }}" class="space-y-6">

                        @csrf
                        @method('patch')

                        <!-- Name -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Nama Lengkap
                            </label>

                            <input type="text" name="name" value="{{ old('name', Auth::user()->name) }}"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4 focus:ring-2 focus:ring-[#427AB5] focus:outline-none transition">

                            @error('name')
                                <p class="text-red-500 text-sm mt-2">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Email
                            </label>

                            <input type="email" name="email" value="{{ old('email', Auth::user()->email) }}"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4 focus:ring-2 focus:ring-[#427AB5] focus:outline-none transition">

                            @error('email')
                                <p class="text-red-500 text-sm mt-2">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <button type="submit"
                            class="w-full bg-[#427AB5] hover:bg-[#35689c] text-white px-8 py-4 rounded-2xl font-semibold transition shadow-lg">
                            <i class="fa-solid fa-floppy-disk mr-2"></i>
                            Simpan Perubahan
                        </button>

                    </form>
                </div>

                <!-- PASSWORD -->
                <div class="card-hover bg-white rounded-[2rem] p-8 border border-slate-100 shadow-sm">

                    <div class="flex items-center gap-3 mb-8">

                        <div class="w-12 h-12 rounded-2xl bg-[#427AB5]/10 flex items-center justify-center">
                            <i class="fa-solid fa-lock text-[#427AB5]"></i>
                        </div>

                        <div>
                            <h2 class="text-2xl font-bold">
                                Update Password
                            </h2>

                            <p class="text-slate-400 text-sm">
                                Pastikan akun Anda tetap aman
                            </p>
                        </div>

                    </div>

                    <form method="POST" action="{{ route('password.update') }}" class="space-y-5">

                        @csrf
                        @method('put')

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Password Saat Ini
                            </label>

                            <input type="password" name="current_password" placeholder="Masukkan password saat ini"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4 focus:ring-2 focus:ring-[#427AB5] focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Password Baru
                            </label>

                            <input type="password" name="password" placeholder="Masukkan password baru"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4 focus:ring-2 focus:ring-[#427AB5] focus:outline-none">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-2">
                                Konfirmasi Password
                            </label>

                            <input type="password" name="password_confirmation" placeholder="Konfirmasi password baru"
                                class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-4 focus:ring-2 focus:ring-[#427AB5] focus:outline-none">
                        </div>

                        <button type="submit"
                            class="w-full bg-[#427AB5] hover:bg-[#35689c] text-white px-8 py-4 rounded-2xl font-semibold transition shadow-lg">
                            <i class="fa-solid fa-key mr-2"></i>
                            Update Password
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </main>

    @include('layouts.footer')

</body>

</html>
