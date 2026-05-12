<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja - Unggul Marketplace</title>
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%23427AB5'><path d='M19 7h-3V6a4 4 0 0 0-8 0v1H5a2 2 0 0 0-2 2v11a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2zm-9-1a2 2 0 0 1 4 0v1h-4V6zm9 14H5V9h14v11z'/></svg>">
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
            transform: translateY(-3px);
        }
    </style>
</head>

<body class="bg-[#F6F9FC] text-slate-800">
    @include('layouts.navbar')

    <main class="container mx-auto px-6 py-12">
        <div
            class="bg-gradient-to-r from-[#427AB5] to-[#35689c] rounded-[2.5rem] p-8 md:p-10 mb-10 text-white shadow-2xl shadow-blue-100 relative overflow-hidden">
            <div class="absolute -right-10 -top-10 w-52 h-52 bg-white/10 rounded-full"></div>
            <div class="relative z-10">
                <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight mb-3">Keranjang Belanja</h1>
                <p class="text-blue-100 text-sm md:text-base">Kelola produk pilihan Anda sebelum melanjutkan pembayaran.
                </p>
            </div>
        </div>

        <div class="{{ $cartItems->count() > 0 ? 'grid grid-cols-1 lg:grid-cols-3 gap-8' : '' }}">

            <div class="{{ $cartItems->count() > 0 ? 'lg:col-span-2' : 'max-w-4xl mx-auto w-full' }} space-y-5">
                @forelse($cartItems as $item)
                    <div class="card-hover bg-white rounded-[2rem] border border-slate-100 p-5 shadow-sm">
                        <div class="flex flex-col md:flex-row md:items-center gap-5">
                            <div
                                class="w-full md:w-28 h-28 rounded-[1.5rem] overflow-hidden bg-slate-50 border border-slate-100">
                                <img src="{{ $item->product->image }}" class="w-full h-full object-cover">
                            </div>

                            <div class="flex-1">
                                <h3 class="text-xl font-extrabold text-slate-800 mb-2">{{ $item->product->name }}</h3>
                                <p class="text-sm text-slate-400 mb-4">Jumlah Produk : <span
                                        class="font-bold text-slate-700">{{ $item->quantity }}</span></p>
                                <div class="flex items-center justify-between">
                                    <h4 class="text-2xl font-black text-[#427AB5]">
                                        Rp {{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                                    </h4>
                                    <form action="{{ route('cart.remove', $item->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            class="w-11 h-11 rounded-2xl bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all duration-300 flex items-center justify-center">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div
                        class="bg-white rounded-[3rem] border border-dashed border-slate-200 py-24 px-8 text-center shadow-sm">
                        <div
                            class="w-28 h-28 mx-auto bg-[#427AB5]/10 rounded-full flex items-center justify-center mb-8">
                            <i class="fa-solid fa-basket-shopping text-5xl text-[#427AB5]"></i>
                        </div>
                        <h2 class="text-3xl font-black text-slate-800 mb-4">Keranjang Masih Kosong</h2>
                        <p class="text-slate-400 text-base mb-10 max-w-sm mx-auto">Yuk mulai belanja produk terbaik
                            marketplace sekarang sebelum kehabisan stok!</p>
                        <a href="{{ route('catalog') }}"
                            class="inline-flex items-center gap-4 bg-[#427AB5] hover:bg-[#35689c] text-white px-10 py-5 rounded-[2rem] font-bold transition-all shadow-xl shadow-blue-100 transform hover:-translate-y-1">
                            <i class="fa-solid fa-store"></i>
                            <span>Mulai Belanja</span>
                        </a>
                    </div>
                @endforelse
            </div>

            @if ($cartItems->count() > 0)
                <div class="space-y-6">
                    <div class="bg-white rounded-[2.5rem] border border-slate-100 p-8 shadow-sm sticky top-28">
                        <div class="flex items-center gap-3 mb-8">
                            <div class="w-12 h-12 rounded-2xl bg-[#427AB5]/10 flex items-center justify-center">
                                <i class="fa-solid fa-receipt text-[#427AB5]"></i>
                            </div>
                            <div>
                                <h2 class="text-2xl font-extrabold text-slate-800">Ringkasan</h2>
                                <p class="text-sm text-slate-400">Total pembayaran belanja Anda</p>
                            </div>
                        </div>

                        <div class="space-y-5 mb-8">
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500">Total Produk</span>
                                <span class="font-bold text-slate-800">{{ $cartItems->sum('quantity') }}</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-slate-500">Total Harga</span>
                                <span class="text-2xl font-black text-[#427AB5]">
                                    Rp
                                    {{ number_format($cartItems->sum(fn($item) => $item->product->price * $item->quantity), 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <form action="{{ route('checkout.process') }}" method="POST">
                            @csrf
                            <input type="hidden" name="from_cart" value="1">
                            <button type="submit"
                                class="w-full bg-[#427AB5] text-white py-4 rounded-2xl font-black shadow-xl shadow-blue-100 hover:bg-[#356291] transition transform active:scale-95">
                                Checkout Sekarang
                            </button>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </main>

    @include('layouts.footer')
</body>

</html>
