<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil - Unggul Marketplace</title>
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23427AB5'><path d='M19 7h-3V6a4 4 0 0 0-8 0v1H5a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2zm-9-1a2 2 0 0 1 4 0v1h-4V6zm9 14H5V9h14v11z'/></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="bg-slate-100 text-slate-800">
    @include('layouts.navbar')

    <main class="container mx-auto px-6 py-12">
        <div class="max-w-7xl mx-auto">
            <!-- GRID UTAMA -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- KOLOM KIRI: RINGKASAN (Sticky di Desktop) -->
                <div class="lg:col-span-4 lg:sticky lg:top-10 space-y-6">
                    <div
                        class="bg-white rounded-[2.5rem] p-8 shadow-[0_20px_50px_rgba(0,0,0,0.04)] border border-slate-100 text-center relative overflow-hidden group">
                        <!-- Dekorasi Lingkaran -->
                        <div
                            class="absolute -top-10 -right-10 w-32 h-32 bg-[#427AB5]/5 rounded-full transition-transform duration-700 group-hover:scale-150">
                        </div>

                        <div class="relative z-10">
                            <!-- Avatar Inisial -->
                            <div
                                class="w-24 h-24 rounded-3xl bg-gradient-to-br from-[#427AB5] to-[#35689c] flex items-center justify-center shadow-lg shadow-blue-200 mx-auto mb-6 rotate-3 transition-transform duration-300 group-hover:rotate-0">
                                <span class="text-white text-4xl font-black">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                            </div>

                            <h1 class="text-2xl font-black text-slate-800 mb-1 leading-tight">Pengaturan Akun</h1>
                            <p class="text-slate-400 text-sm mb-8">Kelola keamanan dan identitas profil Anda</p>

                            <div class="space-y-3">
                                <a href="{{ route('profile.index') }}"
                                    class="flex items-center justify-center gap-2 w-full bg-slate-50 text-slate-600 py-3 rounded-2xl font-bold text-sm hover:bg-slate-100 transition-all">
                                    <i class="fa-solid fa-arrow-left text-xs"></i> Kembali ke Profil
                                </a>
                            </div>
                        </div>

                        <div class="mt-8 pt-8 border-t border-slate-50">
                            <div
                                class="flex items-center gap-3 p-4 bg-blue-50/50 rounded-2xl border border-blue-100/50">
                                <i class="fa-solid fa-shield-check text-[#427AB5]"></i>
                                <p
                                    class="text-[11px] text-[#427AB5] font-bold uppercase tracking-wider text-left leading-relaxed">
                                    Data Anda terlindungi dengan enkripsi end-to-end
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: FORMS (Scrollable) -->
                <div class="lg:col-span-8 space-y-8">

                    <!-- FORM INFORMASI PROFIL -->
                    <div
                        class="bg-white rounded-[3rem] p-10 shadow-[0_20px_50px_rgba(0,0,0,0.04)] border border-slate-100 relative overflow-hidden">
                        <!-- Dekorasi Halus di Pojok -->
                        <div
                            class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-[#427AB5]/5 to-transparent rounded-bl-full">
                        </div>

                        <div class="relative z-10">
                            <!-- Header Section -->
                            <div class="flex flex-col items-center text-center mb-10">
                                <div
                                    class="w-16 h-16 rounded-2xl bg-[#427AB5]/10 flex items-center justify-center mb-4 shadow-sm">
                                    <i class="fa-solid fa-address-card text-2xl text-[#427AB5]"></i>
                                </div>
                                <h2 class="text-2xl font-black text-slate-800">Informasi Profil</h2>
                                <p class="text-slate-400 text-sm mt-1">Perbarui identitas publik dan kontak utama Anda
                                </p>
                            </div>

                            <form method="POST" action="{{ route('profile.update') }}" class="space-y-8">
                                @csrf
                                @method('patch')

                                <!-- Input Group -->
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <!-- Nama -->
                                    <div class="space-y-2 group">
                                        <label
                                            class="text-sm font-bold text-slate-700 ml-1 group-focus-within:text-[#427AB5] transition-colors">
                                            Nama Lengkap
                                        </label>
                                        <div class="relative">
                                            <input type="text" name="name"
                                                value="{{ old('name', Auth::user()->name) }}"
                                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-5 py-4 focus:ring-4 focus:ring-[#427AB5]/10 focus:border-[#427AB5] focus:bg-white focus:outline-none transition-all duration-300 shadow-sm"
                                                placeholder="Masukkan nama lengkap">
                                        </div>
                                        @error('name')
                                            <p class="text-red-500 text-xs mt-1 flex items-center gap-1">
                                                <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                            </p>
                                        @enderror
                                    </div>

                                    <!-- Email -->
                                    <div class="space-y-2 group">
                                        <label
                                            class="text-sm font-bold text-slate-700 ml-1 group-focus-within:text-[#427AB5] transition-colors">
                                            Alamat Email
                                        </label>
                                        <div class="relative">
                                            <input type="email" name="email"
                                                value="{{ old('email', Auth::user()->email) }}"
                                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-5 py-4 focus:ring-4 focus:ring-[#427AB5]/10 focus:border-[#427AB5] focus:bg-white focus:outline-none transition-all duration-300 shadow-sm"
                                                placeholder="nama@email.com">
                                        </div>
                                        @error('email')
                                            <p class="text-red-500 text-xs mt-1 flex items-center gap-1">
                                                <i class="fa-solid fa-circle-exclamation"></i> {{ $message }}
                                            </p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Button Section: Tengah -->
                                <div class="flex flex-col items-center pt-4">
                                    <button type="submit"
                                        class="group relative bg-[#427AB5] hover:bg-[#35689c] text-white px-10 py-4 rounded-2xl font-bold transition-all duration-300 shadow-xl shadow-blue-100 hover:shadow-blue-200 hover:-translate-y-1 flex items-center gap-3">
                                        <i
                                            class="fa-solid fa-floppy-disk group-hover:scale-110 transition-transform"></i>
                                        Simpan Perubahan
                                    </button>
                                    <p class="text-[10px] text-slate-400 mt-4 uppercase tracking-[0.2em] font-bold">
                                        Terakhir diperbarui: {{ Auth::user()->updated_at->diffForHumans() }}</p>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- FORM PASSWORD -->
                    <div
                        class="bg-white rounded-[3rem] p-10 shadow-[0_20px_50px_rgba(0,0,0,0.04)] border border-slate-100 relative overflow-hidden">
                        <!-- Dekorasi Keamanan di Pojok -->
                        <div
                            class="absolute top-0 right-0 w-32 h-32 bg-gradient-to-br from-amber-500/5 to-transparent rounded-bl-full">
                        </div>

                        <div class="relative z-10">
                            <!-- Header Section: Centered -->
                            <div class="flex flex-col items-center text-center mb-10">
                                <div
                                    class="w-16 h-16 rounded-2xl bg-[#427AB5]/10 flex items-center justify-center mb-4 shadow-sm">
                                    <i class="fa-solid fa-key text-2xl text-[#427AB5]"></i>
                                </div>
                                <h2 class="text-2xl font-black text-slate-800">Keamanan Password</h2>
                                <p class="text-slate-400 text-sm mt-1">Gunakan kombinasi yang kuat untuk melindungi akun
                                    Anda</p>
                            </div>

                            <form method="POST" action="{{ route('password.update') }}" class="space-y-8">
                                @csrf
                                @method('put')

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                                    <!-- Password Saat Ini: Full Width -->
                                    <div class="md:col-span-2 space-y-2 group">
                                        <label
                                            class="text-sm font-bold text-slate-700 ml-1 group-focus-within:text-amber-600 transition-colors">
                                            Password Saat Ini
                                        </label>
                                        <div class="relative">
                                            <input type="password" name="current_password" placeholder="••••••••"
                                                class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-5 py-4 focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 focus:bg-white focus:outline-none transition-all duration-300 shadow-sm">
                                        </div>
                                    </div>

                                    <!-- Password Baru -->
                                    <div class="space-y-2 group">
                                        <label
                                            class="text-sm font-bold text-slate-700 ml-1 group-focus-within:text-amber-600 transition-colors">
                                            Password Baru
                                        </label>
                                        <input type="password" name="password" placeholder="Minimal 8 karakter"
                                            class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-5 py-4 focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 focus:bg-white focus:outline-none transition-all duration-300 shadow-sm">
                                    </div>

                                    <!-- Konfirmasi Password -->
                                    <div class="space-y-2 group">
                                        <label
                                            class="text-sm font-bold text-slate-700 ml-1 group-focus-within:text-amber-600 transition-colors">
                                            Konfirmasi Password Baru
                                        </label>
                                        <input type="password" name="password_confirmation"
                                            placeholder="Ulangi password baru"
                                            class="w-full rounded-2xl border border-slate-200 bg-slate-50/50 px-5 py-4 focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 focus:bg-white focus:outline-none transition-all duration-300 shadow-sm">
                                    </div>
                                </div>

                                <!-- Button Section: Tengah -->
                                <div class="flex flex-col items-center pt-4">
                                    <button type="submit"
                                        class="group relative bg-[#427AB5] hover:bg-[#35689c] text-white px-10 py-4 rounded-2xl font-bold transition-all duration-300 shadow-xl shadow-blue-100 hover:shadow-blue-200 hover:-translate-y-1 flex items-center gap-3">
                                        <i
                                            class="fa-solid fa-shield-halved group-hover:scale-110 transition-transform"></i>
                                        Perbarui Password
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </main>

    @include('layouts.footer')

</body>

</html>
