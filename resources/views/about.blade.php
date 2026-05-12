<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang Kami - Unggul Marketplace</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23427AB5'><path d='M19 7h-3V6a4 4 0 0 0-8 0v1H5a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2zm-9-1a2 2 0 0 1 4 0v1h-4V6zm9 14H5V9h14v11z'/></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-[#FBFBFE]">

    @include('layouts.navbar')

    <main class="py-16">
        <div class="container mx-auto px-8">
            <div class="max-w-3xl mx-auto text-center mb-16">
                <h2 class="text-[#427AB5] font-black uppercase tracking-[3px] text-[10px] mb-3">Misi Platform</h2>
                <h1 class="text-3xl lg:text-5xl font-extrabold text-slate-900 leading-tight mb-6">
                    Membangun Ekosistem Belanja <br> yang <span class="text-[#427AB5]">Aman & Modern.</span>
                </h1>
                <p class="text-slate-500 text-base leading-relaxed">
                    Unggul Marketplace dikembangkan sebagai platform demonstrasi sistem e-commerce modern. Fokus utama
                    kami adalah integrasi transaksi yang mulus menggunakan teknologi pembayaran terkini.
                </p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div
                    class="bg-slate-900 rounded-[2.5rem] p-8 lg:p-12 shadow-2xl relative overflow-hidden h-[450px] flex items-center justify-center">
                    <div class="relative z-10 text-center">
                        <div
                            class="w-20 h-20 bg-[#427AB5] rounded-3xl flex items-center justify-center mx-auto mb-6 shadow-lg shadow-blue-500/20">
                            <i class="fa-solid fa-code text-white text-3xl"></i>
                        </div>
                        <h3 class="text-white text-xl font-bold mb-2">Tech Stack</h3>
                        <p class="text-slate-400 text-sm">Laravel 13 + Tailwind CSS + Midtrans</p>
                    </div>
                    <div class="absolute top-0 left-0 w-full h-full opacity-10">
                        <div class="absolute top-10 left-10 w-32 h-32 border border-white rounded-full"></div>
                        <div class="absolute -bottom-20 -right-20 w-64 h-64 bg-blue-500 rounded-full blur-3xl"></div>
                    </div>
                </div>

                <div class="space-y-6">
                    <div
                        class="flex gap-5 p-6 bg-white rounded-3xl border border-slate-100 hover:border-[#427AB5]/20 transition-all shadow-sm">
                        <div
                            class="flex-shrink-0 w-12 h-12 bg-blue-50 text-[#427AB5] rounded-2xl flex items-center justify-center text-lg shadow-inner">
                            <i class="fa-solid fa-credit-card"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 mb-1">Integrasi Midtrans</h3>
                            <p class="text-slate-500 text-sm leading-relaxed">Implementasi Payment Gateway untuk
                                mensimulasikan transaksi nyata secara otomatis dan aman.</p>
                        </div>
                    </div>

                    <div
                        class="flex gap-5 p-6 bg-white rounded-3xl border border-slate-100 hover:border-[#427AB5]/20 transition-all shadow-sm">
                        <div
                            class="flex-shrink-0 w-12 h-12 bg-blue-50 text-[#427AB5] rounded-2xl flex items-center justify-center text-lg shadow-inner">
                            <i class="fa-solid fa-layer-group"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 mb-1">Manajemen Multi-Role</h3>
                            <p class="text-slate-500 text-sm leading-relaxed">Sistem login yang memisahkan akses
                                Dashboard Admin untuk manajemen produk dan Dashboard User.</p>
                        </div>
                    </div>

                    <div
                        class="flex gap-5 p-6 bg-white rounded-3xl border border-slate-100 hover:border-[#427AB5]/20 transition-all shadow-sm">
                        <div
                            class="flex-shrink-0 w-12 h-12 bg-blue-50 text-[#427AB5] rounded-2xl flex items-center justify-center text-lg shadow-inner">
                            <i class="fa-solid fa-gauge-high"></i>
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-900 mb-1">Optimasi Performa</h3>
                            <p class="text-slate-500 text-sm leading-relaxed">Dibuat dengan kode yang bersih dan
                                responsif untuk memastikan pengalaman pengguna yang maksimal.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('layouts.footer')
</body>

</html>
