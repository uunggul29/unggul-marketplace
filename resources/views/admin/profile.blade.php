@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <main class="flex-1 p-12">
        <div class="max-w-4xl mx-auto">
            <header class="mb-10">
                <h2 class="text-3xl font-black text-slate-900 tracking-tight">Profil Administrator</h2>
                <p class="text-slate-400 mt-2 font-medium">Kelola informasi akses dan identitas admin Anda.</p>
            </header>

            <div class="bg-white p-10 rounded-[2.5rem] border border-slate-100 shadow-sm">
                <div class="flex items-center gap-6 mb-10">
                    <div
                        class="w-20 h-20 bg-[#427AB5] rounded-3xl flex items-center justify-center text-white text-3xl font-black shadow-lg shadow-blue-100">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="text-xl font-bold">{{ Auth::user()->name }}</h3>
                        <span
                            class="inline-block bg-blue-50 text-[#427AB5] px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest">
                            System {{ Auth::user()->role }}
                        </span>
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="p-6 bg-slate-50 rounded-2xl border border-slate-100">
                        <p class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-1">Email Log</p>
                        <p class="font-bold text-slate-700">{{ Auth::user()->email }}</p>
                    </div>
                    <a href="{{ route('profile.edit') }}"
                        class="inline-block bg-[#427AB5] text-white px-8 py-4 rounded-2xl font-bold hover:bg-[#356291] transition shadow-lg shadow-blue-100">
                        Edit Detail Keamanan
                    </a>
                </div>
            </div>
        </div>
    </main>
@endsection
