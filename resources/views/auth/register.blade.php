<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Unggul Marketplace</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23427AB5'><path d='M19 7h-3V6a4 4 0 0 0-8 0v1H5a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2zm-9-1a2 2 0 0 1 4 0v1h-4V6zm9 14H5V9h14v11z'/></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Dihapus overflow: hidden agar bisa scroll jika layar kecil/mobile */
        body,
        html {
            min-height: 100%;
        }
    </style>
</head>

<body class="bg-[#427AB5]">

    <div class="min-h-screen flex items-center justify-center px-4 py-8">

        <div class="w-full max-w-xs bg-white rounded-[2.5rem] shadow-2xl p-6">

            <div class="text-center mb-4">
                <div class="w-12 h-12 bg-[#427AB5] rounded-xl flex items-center justify-center mx-auto mb-2">
                    <i class="fa-solid fa-user-plus text-white text-lg"></i>
                </div>
                <h1 class="text-2xl font-extrabold text-slate-800">Daftar</h1>
                <p class="text-slate-500 text-[11px]">Buat akun baru untuk melanjutkan</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Nama Lengkap -->
                <div class="mb-3">
                    <label for="name" class="block text-[11px] font-bold text-slate-700 mb-1 ml-1">Nama
                        Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                        placeholder="Masukkan nama lengkap"
                        class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-[#427AB5] focus:outline-none bg-slate-50">
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="block text-[11px] font-bold text-slate-700 mb-1 ml-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required
                        placeholder="Masukkan email"
                        class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-[#427AB5] focus:outline-none bg-slate-50">
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="block text-[11px] font-bold text-slate-700 mb-1 ml-1">Password</label>
                    <div class="relative">
                        <input id="password" type="password" name="password" required placeholder="Masukkan password"
                            class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-[#427AB5] focus:outline-none bg-slate-50">
                        <button type="button" onclick="togglePassword('password', 'eye-reg')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400">
                            <i id="eye-reg" class="fa-solid fa-eye text-xs"></i>
                        </button>
                    </div>
                </div>

                <!-- Konfirmasi Password -->
                <div class="mb-5">
                    <label for="password_confirmation"
                        class="block text-[11px] font-bold text-slate-700 mb-1 ml-1">Konfirmasi</label>
                    <div class="relative">
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                            placeholder="Ulangi password"
                            class="w-full rounded-xl border border-slate-200 px-4 py-2 text-sm focus:ring-2 focus:ring-[#427AB5] focus:outline-none bg-slate-50">
                        <button type="button" onclick="togglePassword('password_confirmation', 'eye-conf')"
                            class="absolute inset-y-0 right-0 pr-3 flex items-center text-slate-400">
                            <i id="eye-conf" class="fa-solid fa-eye text-xs"></i>
                        </button>
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-[#427AB5] hover:bg-[#35689c] text-white text-sm font-bold py-3 rounded-xl transition duration-300 shadow-lg">
                    Daftar
                </button>

                <div class="text-center mt-4">
                    <p class="text-[11px] text-slate-500">
                        Sudah punya akun? <a href="{{ route('login') }}"
                            class="text-[#427AB5] font-bold hover:underline">Masuk</a>
                    </p>
                </div>
            </form>
        </div>
    </div>

    <script>
        function togglePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>

</body>

</html>
