<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil - Unggul Marketplace</title>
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

                <!-- KOLOM KIRI: INFO PROFIL (Sticky di Desktop) -->
                <div class="lg:col-span-4 lg:sticky lg:top-10 space-y-6">

                    <!-- KARTU PROFIL UTAMA -->
                    <div
                        class="bg-white rounded-[2.5rem] p-8 shadow-[0_20px_50px_rgba(0,0,0,0.04)] border border-slate-100 relative overflow-hidden group">
                        <!-- Dekorasi Background -->
                        <div
                            class="absolute -top-10 -right-10 w-32 h-32 bg-[#427AB5]/5 rounded-full group-hover:scale-150 transition-transform duration-700">
                        </div>

                        <div class="relative z-10 flex flex-col items-center text-center">
                            <!-- Avatar Inisial dengan Hover -->
                            <div
                                class="w-24 h-24 rounded-3xl bg-gradient-to-br from-[#427AB5] to-[#35689c] flex items-center justify-center shadow-lg shadow-blue-200 mb-6 rotate-3 group-hover:rotate-0 transition-transform duration-300">
                                <span class="text-white text-4xl font-black">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                            </div>

                            <h1 class="text-2xl font-black text-slate-800 mb-1 leading-tight">
                                {{ Auth::user()->name }}
                            </h1>
                            <p class="text-slate-400 text-sm mb-6">{{ Auth::user()->email }}</p>

                            <div class="flex gap-2 w-full">
                                <a href="{{ route('profile.edit') }}"
                                    class="flex-1 bg-slate-50 text-slate-600 py-3 rounded-2xl font-bold text-sm hover:bg-[#427AB5] hover:text-white transition-all duration-300">
                                    <i class="fa-solid fa-pen-to-square mr-2"></i>Edit
                                </a>
                                @if (Auth::user()->role === 'admin')
                                    <a href="{{ route('admin.dashboard') }}"
                                        class="p-3 bg-amber-50 text-amber-600 rounded-2xl hover:bg-amber-500 hover:text-white transition-all">
                                        <i class="fa-solid fa-chart-line"></i>
                                    </a>
                                @endif
                            </div>
                        </div>

                        <!-- Info Tambahan -->
                        <div class="mt-8 pt-8 border-t border-slate-50 space-y-4">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-slate-400 font-medium">Status Akun</span>
                                <span
                                    class="px-3 py-1 bg-green-100 text-green-600 rounded-full font-bold text-[10px] uppercase tracking-wider">Aktif</span>
                            </div>
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-slate-400 font-medium">Bergabung Sejak</span>
                                <span
                                    class="text-slate-700 font-bold">{{ Auth::user()->created_at->format('M Y') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- KARTU STATS RINGKAS -->
                    <div
                        class="bg-[#427AB5] rounded-[2rem] p-6 text-white shadow-xl shadow-blue-100 flex items-center justify-between">
                        <div>
                            <p class="text-blue-100 text-xs font-bold uppercase tracking-widest mb-1">Total Pesanan</p>
                            <h3 class="text-3xl font-black">{{ Auth::user()->orders->count() }}</h3>
                        </div>
                        <div class="w-12 h-12 bg-white/20 rounded-2xl flex items-center justify-center">
                            <i class="fa-solid fa-bag-shopping text-xl"></i>
                        </div>
                    </div>
                </div>

                <!-- KOLOM KANAN: AKTIVITAS (Scrollable) -->
                <div class="lg:col-span-8 space-y-6">
                    <div
                        class="bg-white rounded-[2.5rem] p-8 shadow-[0_20px_50px_rgba(0,0,0,0.04)] border border-slate-100">
                        <div class="flex items-center justify-between mb-8">
                            <div>
                                <h2 class="text-xl font-black text-slate-800">Riwayat Pesanan</h2>
                                <p class="text-slate-400 text-sm">Pantau status transaksi terakhir Anda</p>
                            </div>
                        </div>

                        <div class="space-y-4">
                            @forelse (Auth::user()->orders()->latest()->take(10)->get() as $order)
                                <div
                                    class="group flex items-center justify-between p-5 bg-white rounded-3xl border border-slate-100 hover:border-[#427AB5]/20 hover:shadow-md transition-all duration-300">
                                    <div class="flex items-center gap-5">
                                        <div
                                            class="w-12 h-12 rounded-2xl bg-slate-50 group-hover:bg-blue-50 flex items-center justify-center transition-colors">
                                            <i class="fa-solid fa-receipt text-[#427AB5]"></i>
                                        </div>
                                        <div>
                                            <h4
                                                class="font-bold text-slate-800 group-hover:text-[#427AB5] transition-colors">
                                                {{ $order->number }}
                                            </h4>
                                            <p class="text-xs text-slate-400">
                                                {{ $order->created_at->format('d F Y') }} •
                                                {{ $order->created_at->diffForHumans() }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="text-right">
                                        <p class="font-black text-slate-800 mb-1">
                                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                        </p>
                                        <span
                                            class="text-[9px] px-3 py-1.5 rounded-xl font-black uppercase tracking-tighter
                                            {{ $order->status == 'paid' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}">
                                            {{ $order->status }}
                                        </span>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-16">
                                    <div
                                        class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4 border border-dashed border-slate-200">
                                        <i class="fa-solid fa-box-open text-slate-300 text-3xl"></i>
                                    </div>
                                    <h3 class="text-slate-500 font-bold">Belum ada pesanan</h3>
                                    <p class="text-slate-400 text-sm mb-6">Ayo mulai belanja produk unggulan kami!</p>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    @include('layouts.footer')

</body>

</html>
