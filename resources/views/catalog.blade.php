<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Produk - Unggul Marketplace</title>
    <link rel="icon" type="image/svg+xml"
        href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23427AB5'><path d='M19 7h-3V6a4 4 0 0 0-8 0v1H5a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2zm-9-1a2 2 0 0 1 4 0v1h-4V6zm9 14H5V9h14v11z'/></svg>">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .product-card:hover {
            transform: translateY(-8px);
        }

        .btn-glow:hover {
            box-shadow: 0 10px 25px -5px rgba(66, 122, 181, 0.4);
        }
    </style>
</head>

<body class="bg-[#F8FAFC] text-slate-800">

    @include('layouts.navbar')

    <header class="relative py-16 overflow-hidden bg-white border-b border-slate-100">

        <!-- Background Blur -->
        <div
            class="absolute top-0 right-0 -translate-y-12 translate-x-12 w-72 h-72 bg-blue-100 rounded-full blur-3xl opacity-50">
        </div>
        <div
            class="absolute bottom-0 left-0 translate-y-12 -translate-x-12 w-72 h-72 bg-blue-50 rounded-full blur-3xl opacity-60">
        </div>

        <div class="container mx-auto px-6 relative z-10">
            <div class="flex flex-col lg:flex-row items-start justify-between gap-10">

                <div class="max-w-2xl">
                    <!-- Heading -->
                    <h1 class="text-4xl md:text-5xl font-black text-slate-900 leading-tight mb-5">
                        Temukan Produk <br>
                        <span class="text-[#427AB5]">
                            Pilihan Terbaik Anda
                        </span>
                    </h1>

                    <!-- Desc -->
                    <p class="text-slate-500 text-base md:text-lg leading-relaxed">
                        Jelajahi berbagai produk berkualitas dengan tampilan modern,
                        transaksi aman, dan pengalaman belanja yang nyaman.
                    </p>
                </div>

                <!-- Search Container -->
                <div class="w-full max-w-[500px] lg:mt-2">
                    <form action="{{ route('catalog') }}" method="GET"
                        class="group relative flex items-center p-1.5 bg-white border border-slate-200 rounded-2xl shadow-sm hover:shadow-md transition-all duration-300 focus-within:border-[#427AB5] focus-within:ring-4 focus-within:ring-[#427AB5]/10">

                        <div class="pl-4 text-slate-400 group-focus-within:text-[#427AB5] transition-colors">
                            <i class="fa-solid fa-magnifying-glass"></i>
                        </div>

                        <input type="text" name="search" placeholder="Cari produk..."
                            value="{{ request('search') }}"
                            class="flex-1 bg-transparent px-3 py-3 text-sm text-slate-700 placeholder:text-slate-400 outline-none border-none focus:ring-0">

                        @if (request('search'))
                            <a href="{{ route('catalog') }}" title="Reset Pencarian"
                                class="mr-2 w-8 h-8 flex items-center justify-center rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all duration-200">
                                <i class="fa-solid fa-xmark"></i>
                            </a>
                        @endif

                        <button type="submit"
                            class="bg-[#427AB5] hover:bg-[#366496] text-white px-6 py-2.5 rounded-xl font-medium transition-all duration-200 active:scale-95 flex items-center gap-2 shadow-sm shadow-[#427AB5]/30">
                            <span class="text-sm">Cari</span>
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </header>

    <main class="container mx-auto px-6 py-12">
        @if (request('search'))
            <div
                class="mb-10 flex flex-col md:flex-row md:items-center justify-between gap-4 bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center text-[#427AB5]">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </div>
                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase tracking-wider">Hasil Pencarian</p>
                        <h2 class="text-lg font-bold text-slate-800">
                            Menampilkan hasil untuk: <span class="text-[#427AB5]">"{{ request('search') }}"</span>
                        </h2>
                    </div>
                </div>
            </div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @forelse ($products as $product)
                <div
                    class="product-card bg-white rounded-[2.5rem] border border-slate-100 p-4 shadow-sm hover:shadow-2xl transition-all duration-500 group flex flex-col">
                    <div class="relative overflow-hidden rounded-[2rem] mb-5 h-56 bg-slate-50">
                        <img src="{{ $product->image }}"
                            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">

                        <div
                            class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                            <a href="{{ route('catalog.show', $product->id) }}"
                                class="bg-white text-slate-900 px-5 py-2.5 rounded-xl font-bold text-xs shadow-xl transform translate-y-4 group-hover:translate-y-0 transition-transform duration-300">
                                Lihat Detail
                            </a>
                        </div>
                    </div>

                    <div class="px-2 mb-6">
                        <h3
                            class="font-bold text-slate-800 text-lg line-clamp-1 group-hover:text-[#427AB5] transition-colors">
                            {{ $product->name }}
                        </h3>
                        <div class="flex items-baseline gap-1 mt-1">
                            <span class="text-[#427AB5] font-black text-2xl italic font-serif">Rp</span>
                            <span class="text-[#427AB5] font-black text-2xl tracking-tighter">
                                {{ number_format($product->price, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <div class="flex items-center justify-center gap-4 mt-auto">
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-none">
                            @csrf
                            <button type="submit"
                                class="w-14 h-14 bg-slate-50 text-slate-400 rounded-2xl hover:bg-blue-50 hover:text-[#427AB5] transition-all duration-300 flex items-center justify-center text-xl border border-slate-100 group">
                                <i class="fa-solid fa-cart-plus transition-transform group-hover:scale-110"></i>
                            </button>
                        </form>

                        <form action="{{ route('checkout.process') }}" method="POST" class="flex-none">
                            @csrf
                            <input type="hidden" name="product_name" value="{{ $product->name }}">
                            <input type="hidden" name="price" value="{{ $product->price }}">

                            <button type="submit"
                                class="w-14 h-14 bg-slate-50 text-slate-400 rounded-2xl hover:bg-blue-50 hover:text-[#427AB5] transition-all duration-300 flex items-center justify-center text-xl border border-slate-100 group">
                                <i class="fa-solid fa-bag-shopping transition-transform group-hover:scale-110"></i>
                            </button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="col-span-full py-20 flex flex-center justify-center">
                    <div class="text-center">
                        <div
                            class="w-32 h-32 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6 text-slate-300">
                            <i class="fa-solid fa-box-open text-5xl"></i>
                        </div>
                        <h3 class="text-2xl font-black text-slate-800 mb-2">Produk Tidak Ditemukan</h3>
                        <p class="text-slate-400 max-w-xs mx-auto mb-8">
                            Maaf, kami tidak dapat menemukan produk dengan kata kunci <span
                                class="font-bold text-slate-600">"{{ request('search') }}"</span>.
                        </p>
                        <a href="{{ route('catalog') }}"
                            class="bg-[#427AB5] text-white px-8 py-4 rounded-2xl font-bold shadow-lg shadow-blue-100 hover:bg-[#35689c] transition">
                            Lihat Semua Produk
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </main>

    @include('layouts.footer')

</body>

</html>
