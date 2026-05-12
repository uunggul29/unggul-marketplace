<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unggul Marketplace - Platform Belanja Modern</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23427AB5'><path d='M19 7h-3V6a4 4 0 0 0-8 0v1H5a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2zm-9-1a2 2 0 0 1 4 0v1h-4V6zm9 14H5V9h14v11z'/></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .hero-gradient {
            background: linear-gradient(135deg, #427AB5 0%, #2D527A 100%);
        }
    </style>
</head>

<body class="bg-[#FBFBFE]">

    @include('layouts.navbar')

    <section class="hero-gradient py-20 px-8 relative overflow-hidden">
        <div class="container mx-auto flex flex-col lg:flex-row items-center gap-12 relative z-10">
            <div class="lg:w-3/5 text-white">
                <div
                    class="inline-flex items-center gap-2 bg-white/10 border border-white/20 px-4 py-2 rounded-full mb-8">
                    <i class="fa-solid fa-shield-check text-green-400"></i>
                    <span class="text-[10px] font-black uppercase tracking-[2px]">Secure Payment Integrated</span>
                </div>
                <h1 class="text-5xl lg:text-6xl font-extrabold leading-tight mb-6">
                    Belanja Kebutuhan <br> Jauh Lebih <span class="text-blue-300 italic">Mudah.</span>
                </h1>
                <p class="text-blue-100 text-lg mb-10 max-w-xl leading-relaxed opacity-90">
                    Platform marketplace modern dengan sistem pembayaran otomatis. Cepat, aman, dan didesain khusus
                    untuk kenyamanan transaksi Anda.
                </p>
                <div class="flex flex-wrap gap-5">
                    <a href="{{ route('catalog') }}"
                        class="bg-white text-[#427AB5] px-8 py-4 rounded-2xl font-extrabold text-base hover:shadow-2xl transition-all transform hover:-translate-y-1">
                        Jelajahi Katalog <i class="fa-solid fa-bag-shopping ml-2"></i>
                    </a>
                    <a href="#features"
                        class="bg-white/10 backdrop-blur-md text-white border border-white/20 px-8 py-4 rounded-2xl font-extrabold text-base hover:bg-white/20 transition-all">
                        Lihat Fitur
                    </a>
                </div>
            </div>

            <div class="lg:w-2/5 relative hidden lg:block">
                <div class="bg-white/5 p-4 rounded-[2.5rem] border border-white/10 shadow-2xl">
                    <div class="bg-white rounded-[2rem] p-8 shadow-inner">
                        <div class="space-y-4">
                            <div
                                class="h-40 bg-slate-50 rounded-2xl border border-slate-100 flex items-center justify-center">
                                <i class="fa-solid fa-credit-card text-4xl text-slate-200"></i>
                            </div>
                            <div class="h-3 bg-slate-100 rounded-full w-3/4"></div>
                            <div class="h-3 bg-slate-50 rounded-full w-1/2"></div>
                            <div class="pt-4 flex gap-3">
                                <div class="h-10 bg-[#427AB5] rounded-xl flex-1"></div>
                                <div class="h-10 bg-slate-100 rounded-xl w-12"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="features" class="py-24 container mx-auto px-8">
        <div class="text-center max-w-2xl mx-auto mb-16">
            <h2 class="text-[#427AB5] font-black uppercase tracking-widest text-xs mb-3">Kenapa Memilih Kami</h2>
            <h3 class="text-3xl font-extrabold text-slate-900">Pengalaman Belanja yang Berbeda</h3>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10">
            <div
                class="group p-10 bg-white rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300">
                <div
                    class="w-14 h-14 bg-blue-50 text-[#427AB5] rounded-2xl flex items-center justify-center text-2xl mb-6">
                    <i class="fa-solid fa-bolt"></i>
                </div>
                <h4 class="text-xl font-bold mb-4 text-slate-800">Transaksi Instan</h4>
                <p class="text-slate-500 text-sm leading-relaxed">Proses checkout ringkas tanpa ribet, mendukung
                    pembayaran otomatis melalui Midtrans.</p>
            </div>

            <div
                class="group p-10 bg-white rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300">
                <div
                    class="w-14 h-14 bg-blue-50 text-[#427AB5] rounded-2xl flex items-center justify-center text-2xl mb-6">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h4 class="text-xl font-bold mb-4 text-slate-800">Keamanan Terjamin</h4>
                <p class="text-slate-500 text-sm leading-relaxed">Data transaksi Anda aman dan terenkripsi dengan
                    standar keamanan industri perbankan.</p>
            </div>

            <div
                class="group p-10 bg-white rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-xl transition-all duration-300">
                <div
                    class="w-14 h-14 bg-blue-50 text-[#427AB5] rounded-2xl flex items-center justify-center text-2xl mb-6">
                    <i class="fa-solid fa-mobile-screen-button"></i>
                </div>
                <h4 class="text-xl font-bold mb-4 text-slate-800">Responsive Design</h4>
                <p class="text-slate-500 text-sm leading-relaxed">Nikmati tampilan yang sempurna baik saat Anda belanja
                    via desktop maupun smartphone.</p>
            </div>
        </div>
    </section>

    <section class="container mx-auto px-8 mb-24">
        <div class="bg-slate-900 rounded-[3rem] p-16 text-center relative overflow-hidden">
            <div class="relative z-10">
                <h2 class="text-white text-4xl font-black mb-6">Siap Memulai Transaksi?</h2>
                <p class="text-slate-400 text-base mb-10 max-w-md mx-auto">Gabung sekarang dan nikmati kemudahan belanja
                    di platform masa depan yang simpel dan aman.</p>
                <a href="{{ route('register') }}"
                    class="bg-[#427AB5] text-white px-10 py-4 rounded-2xl font-black hover:bg-blue-600 transition-all inline-block shadow-lg">
                    Daftar Akun
                </a>
            </div>
        </div>
    </section>

    @include('layouts.footer')
</body>

</html>
