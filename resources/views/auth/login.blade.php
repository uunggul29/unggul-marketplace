<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Unggul Marketplace</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23427AB5'><path d='M19 7h-3V6a4 4 0 0 0-8 0v1H5a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2zm-9-1a2 2 0 0 1 4 0v1h-4V6zm9 14H5V9h14v11z'/></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-[#427AB5]">

    <div class="min-h-screen flex items-center justify-center px-4">

        <div class="w-full max-w-md bg-white rounded-3xl shadow-xl p-8">

            <!-- Header -->
            <div class="text-center mb-8">

                <div class="w-16 h-16 bg-[#427AB5] rounded-2xl flex items-center justify-center mx-auto mb-4">
                    <i class="fa-solid fa-user text-white text-2xl"></i>
                </div>

                <h1 class="text-3xl font-extrabold text-slate-800">
                    Masuk
                </h1>

                <p class="text-slate-500 mt-2 text-sm">
                    Masuk ke akun marketplace Anda
                </p>
            </div>

            <!-- Session Status -->
            @if (session('status'))
                <div class="mb-4 p-3 rounded-xl bg-green-100 text-green-700 text-sm">
                    {{ session('status') }}
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="mb-5">
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-2">
                        Email
                    </label>

                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                        autocomplete="username" placeholder="Masukkan email"
                        class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-[#427AB5] focus:outline-none">

                    @error('email')
                        <p class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-6">
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-2">
                        Password
                    </label>

                    <div class="relative">
                        <input id="password" type="password" name="password" required autocomplete="current-password"
                            placeholder="Masukkan password"
                            class="w-full rounded-xl border border-slate-200 px-4 py-3 focus:ring-2 focus:ring-[#427AB5] focus:outline-none">

                        <!-- Tombol Icon Mata -->
                        <button type="button" onclick="togglePassword()"
                            class="absolute inset-y-0 right-0 pr-4 flex items-center text-slate-400 hover:text-slate-600">
                            <i id="eye-icon" class="fa-solid fa-eye"></i>
                        </button>
                    </div>

                    @error('password')
                        <p class="text-red-500 text-sm mt-2">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Button -->
                <button type="submit"
                    class="w-full bg-[#427AB5] hover:bg-[#35689c] text-white font-semibold py-3 rounded-xl transition duration-300">
                    Login
                </button>

                <!-- Register -->
                <div class="text-center mt-6">
                    <p class="text-sm text-slate-500">
                        Belum punya akun? <a href="{{ route('register') }}"
                            class="inline-block mt-2 text-[#427AB5] font-semibold hover:underline">
                            Daftar
                        </a>
                    </p>

                </div>

            </form>

        </div>
    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('eye-icon');

            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                // Ubah icon ke mata tertutup (slash)
                eyeIcon.classList.remove('fa-eye');
                eyeIcon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                // Ubah icon ke mata terbuka
                eyeIcon.classList.remove('fa-eye-slash');
                eyeIcon.classList.add('fa-eye');
            }
        }
    </script>
</body>

</html>
