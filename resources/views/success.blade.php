<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran Berhasil | Unggul</title>
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23427AB5'><path d='M19 7h-3V6a4 4 0 0 0-8 0v1H5a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2zm-9-1a2 2 0 0 1 4 0v1h-4V6zm9 14H5V9h14v11z'/></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap"
        rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .fade-in {
            animation: fadeIn 0.5s ease-out forwards;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.95);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }
    </style>
</head>

<body class="bg-[#427AB5] h-screen flex items-center justify-center p-4">
    <div class="fade-in max-w-sm w-full bg-white p-6 rounded-[1.5rem] shadow-xl border border-slate-100 text-center">

        <div class="relative w-16 h-16 mx-auto mb-4">
            <div class="absolute inset-0 bg-green-100 rounded-full animate-ping opacity-20"></div>
            <div
                class="relative w-16 h-16 bg-green-500 text-white rounded-full flex items-center justify-center shadow-md">
                <i class="fa-solid fa-check text-2xl"></i>
            </div>
        </div>

        <h1 class="text-xl font-bold text-slate-900 mb-2">Pesanan Berhasil!</h1>
        <p class="text-sm text-slate-500 mb-6 px-2">
            Pembayaran telah diverifikasi. Pesananmu segera kami proses.
        </p>

        <div class="bg-slate-50 rounded-2xl p-4 mb-6 border border-slate-100 text-sm">
            <div class="flex justify-between mb-2">
                <span class="text-slate-400">Order ID</span>
                <span class="font-semibold text-slate-700">#{{ $order->number ?? 'INV-123456' }}</span>
            </div>
            <div class="flex justify-between items-center pt-2 border-t border-slate-200">
                <span class="text-slate-400">Status</span>
                <span
                    class="px-2 py-0.5 bg-green-100 text-green-600 rounded-md text-[10px] font-bold uppercase">Lunas</span>
            </div>
        </div>

        <a href="{{ route('catalog') }}"
            class="bg-[#427AB5] text-white w-full py-3 rounded-xl font-semibold text-sm transition-all hover:bg-[#356291] active:scale-95 flex items-center justify-center gap-2">
            <i class="fa-solid fa-house text-xs"></i>
            Kembali ke Beranda
        </a>

        <p class="mt-6 text-[10px] text-slate-300 font-medium uppercase tracking-widest">
            &copy; {{ date('Y') }} Unggul Marketplace
        </p>
    </div>

    <script>
        // Waktu hitung mundur dalam detik
        let secondsLeft = 10;
        const countdownElement = document.getElementById('countdown');

        const interval = setInterval(() => {
            secondsLeft--;

            if (countdownElement) {
                countdownElement.textContent = secondsLeft;
            }

            if (secondsLeft <= 0) {
                clearInterval(interval);
                // Redirect ke halaman katalog
                window.location.href = "{{ route('catalog') }}";
            }
        }, 1000);
    </script>
</body>

</html>
