@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <header class="bg-white/80 backdrop-blur-md border-b border-gray-100 sticky top-0 z-30 px-10 py-6">
        <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Ringkasan Sistem</h2>
        <p class="text-gray-500 text-sm">Pantau performa tokomu hari ini.</p>
    </header>

    <div class="p-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-8 rounded-[2rem] border border-gray-100 shadow-sm hover:shadow-xl transition-all">
                <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fa-solid fa-box text-xl"></i>
                </div>
                <p class="text-gray-500 font-bold text-sm uppercase tracking-widest">Total Produk</p>
            </div>

            <div class="bg-white p-8 rounded-[2rem] border border-gray-100 shadow-sm">
                <div class="w-14 h-14 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center mb-6">
                    <i class="fa-solid fa-money-bill-wave text-xl"></i>
                </div>
                <p class="text-gray-500 font-bold text-sm uppercase tracking-widest">Integrasi</p>
                <h3 class="text-xl font-black text-green-600 mt-2">Midtrans Sandbox</h3>
            </div>
        </div>
    </div>
@endsection
