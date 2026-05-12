<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }} - Unggul Marketplace</title>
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

        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
        }

        .product-image-container:hover .image-zoom {
            transform: scale(1.1);
        }

        .image-zoom {
            transition: transform 0.6s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .btn-gradient {
            background: linear-gradient(135deg, #427AB5 0%, #2D5A8B 100%);
            transition: all 0.3s ease;
        }

        .btn-gradient:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px -5px rgba(66, 122, 181, 0.4);
        }
    </style>
</head>

<body class="bg-[#F8FAFC] text-slate-800">

    @include('layouts.navbar')

    <main class="container mx-auto px-4 md:px-6 py-8 md:py-12">

        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-100 overflow-hidden">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-0">

                <div class="p-4 lg:p-6 bg-white relative">

                    <div class="absolute top-12 left-12 z-20">
                        <a href="{{ route('catalog') }}"
                            class="flex items-center justify-center w-14 h-14 bg-white/90 backdrop-blur-xl border border-white/40 text-slate-700 hover:bg-[#427AB5] hover:text-white rounded-[1.25rem] transition-all duration-500 shadow-2xl shadow-slate-900/10 group">
                            <i
                                class="fa-solid fa-arrow-left text-xl transition-transform duration-500 group-hover:-translate-x-1.5"></i>
                        </a>
                    </div>

                    <div
                        class="relative overflow-hidden rounded-[2rem] h-[250px] md:h-[400px] bg-slate-50 border border-slate-100">
                        <img src="{{ $product->image }}" class="image-zoom w-full h-full object-cover">
                    </div>
                </div>

                <div class="p-8 lg:p-12 flex flex-col justify-center">
                    <div class="mb-4">
                        <span
                            class="inline-flex items-center px-4 py-2 rounded-xl bg-[#427AB5]/10 text-[#427AB5] text-xs font-bold uppercase tracking-widest border border-[#427AB5]/20">
                            <i class="fa-solid fa-tag mr-2 text-[10px]"></i>
                            {{ $product->category->name ?? 'Uncategorized' }}
                        </span>
                    </div>

                    <h1 class="text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-800 leading-tight mb-5">
                        {{ $product->name }}
                    </h1>

                    <div class="mb-8">
                        <p class="text-sm uppercase tracking-[3px] text-slate-400 font-bold mb-2">
                            Harga
                        </p>
                        <h2 class="text-4xl font-black text-[#427AB5]">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </h2>
                    </div>

                    <div class="bg-slate-50 border border-slate-100 rounded-[2rem] p-6 mb-10">
                        <h3 class="font-bold text-slate-800 mb-3 flex items-center gap-2">
                            <i class="fa-solid fa-circle-info text-[#427AB5]"></i>
                            Deskripsi
                        </h3>
                        <p class="text-slate-500 leading-relaxed text-sm">
                            {{ $product->description }}
                        </p>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <form action="{{ route('checkout.process') }}" method="POST">
                            @csrf
                            <input type="hidden" name="product_name" value="{{ $product->name }}">
                            <input type="hidden" name="price" value="{{ $product->price }}">

                            <button
                                class="w-full sm:w-auto px-7 py-4 bg-[#427AB5]/10 text-[#427AB5] rounded-2xl hover:bg-[#427AB5] hover:text-white transition-all duration-300 flex items-center justify-center gap-3 font-semibold">
                                <i class="fa-solid fa-bag-shopping"></i>
                                <span>Beli</span>
                            </button>
                        </form>

                        <form action="{{ route('cart.add', $product->id) }}" method="POST">
                            @csrf
                            <button
                                class="w-full sm:w-auto px-7 py-4 bg-[#427AB5]/10 text-[#427AB5] rounded-2xl hover:bg-[#427AB5] hover:text-white transition-all duration-300 flex items-center justify-center gap-3 font-semibold">
                                <i class="fa-solid fa-basket-shopping"></i>
                                <span>Keranjang</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </main>

    @include('layouts.footer')

</body>

</html>
