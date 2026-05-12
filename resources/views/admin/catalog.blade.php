@extends('layouts.admin')

@section('title', 'Manajemen Katalog')

@section('content')

    <!-- HEADER -->
    <header
        class="bg-white border-b border-slate-200 sticky top-0 z-30 px-10 py-7 flex flex-col md:flex-row md:items-center md:justify-between gap-5">
        <div>
            <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">
                Manajemen Katalog
            </h2>

            <p class="text-slate-400 text-sm mt-1">
                Kelola produk marketplace dengan tampilan modern dan real-time.
            </p>
        </div>

        <button onclick="document.getElementById('modalAdd').classList.remove('hidden')"
            class="bg-[#427AB5] hover:bg-[#35689c] text-white px-7 py-4 rounded-2xl font-semibold shadow-xl shadow-blue-100 flex items-center gap-3 transition-all active:scale-95">
            <i class="fa-solid fa-plus"></i>
            <span>Tambah Produk</span>
        </button>
    </header>

    <!-- CONTENT -->
    <div class="p-10">

        @if (session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-2xl font-medium">
                {{ session('success') }}
            </div>
        @endif

        <!-- CARD -->
        <div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">

            <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-2xl font-extrabold text-slate-800 tracking-tight">
                        Daftar Produk
                    </h3>
                </div>

                <div class="bg-[#427AB5]/5 border border-[#427AB5]/10 px-6 py-3 rounded-[1.5rem] flex items-center gap-3">
                    <div class="text-right">
                        <p class="text-[12px] font-bold text-slate-400 uppercase whitespace-nowrap tracking-widest leading-none">Total:
                            {{ count($products) }} Produk</p>
                    </div>
                </div>
            </div>

            <!-- TABLE -->
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead
                        class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-[3px] border-b border-slate-100">
                        <tr>
                            <th class="px-8 py-5 text-left">Produk</th>
                            <th class="px-8 py-5 text-left">Deskripsi</th>
                            <th class="px-8 py-5 text-center">Harga</th>
                            <th class="px-8 py-5 text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">

                        @foreach ($products as $p)
                            <tr class="hover:bg-slate-50 transition-all duration-300">

                                <!-- PRODUK -->
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-4">
                                        <div>
                                            <h4 class="font-bold text-slate-800 text-base">
                                                {{ $p->name }}
                                            </h4>
                                        </div>
                                    </div>
                                </td>

                                <!-- DESKRIPSI -->
                                <td class="px-8 py-6">
                                    <p class="text-sm text-slate-500 leading-relaxed max-w-sm line-clamp-2">
                                        {{ $p->description }}
                                    </p>
                                </td>

                                <!-- HARGA -->
                                <td class="px-8 py-6 text-center">
                                    <span
                                        class="inline-flex items-center whitespace-nowrap bg-emerald-50 text-emerald-600 px-5 py-3 rounded-2xl font-bold text-sm">
                                        Rp {{ number_format($p->price, 0, ',', '.') }}
                                    </span>
                                </td>

                                <!-- AKSI -->
                                <td class="px-8 py-6">
                                    <div class="flex justify-center gap-3">
                                        <!-- EDIT -->
                                        <button onclick="openEditModal({{ json_encode($p) }})"
                                            class="w-11 h-11 rounded-2xl bg-[#427AB5]/10 text-[#427AB5] hover:bg-[#427AB5] hover:text-white transition-all duration-300 flex items-center justify-center">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>

                                        <!-- DELETE -->
                                        <form action="{{ route('admin.destroy', $p->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Hapus produk ini?')"
                                                class="w-11 h-11 rounded-2xl bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all duration-300 flex items-center justify-center">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH -->
    <div id="modalAdd" class="fixed inset-0 z-[60] hidden">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-[2rem] w-full max-w-lg shadow-2xl overflow-hidden">

                <!-- HEADER -->
                <div class="px-7 py-5 border-b border-slate-100 flex items-center justify-between">

                    <div>
                        <h3 class="text-xl font-extrabold text-slate-800">
                            Tambah Produk
                        </h3>
                        <p class="text-xs text-slate-400 mt-1">
                            Lengkapi data produk marketplace
                        </p>
                    </div>

                    <button onclick="document.getElementById('modalAdd').classList.add('hidden')"
                        class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-red-500 hover:text-white text-slate-500 transition-all flex items-center justify-center">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                <!-- FORM -->
                <form action="{{ route('admin.store') }}" method="POST" enctype="multipart/form-data"
                    class="p-7 space-y-5">
                    @csrf

                    <!-- NAMA -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
                            Nama Produk
                        </label>

                        <input type="text" name="name" placeholder="Masukkan nama produk" value="{{ old('name') }}"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:ring-2 focus:ring-[#427AB5] focus:outline-none">
                    </div>

                    <!-- GRID -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <!-- HARGA -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
                                Harga
                            </label>
                            <input type="number" name="price" placeholder="75000" value="{{ old('price') }}"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:ring-2 focus:ring-[#427AB5] focus:outline-none">
                        </div>

                        <!-- FOTO -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
                                Foto
                            </label>
                            <input type="file" name="image"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#427AB5] focus:outline-none file:mr-3 file:border-0 file:bg-[#427AB5]/10 file:text-[#427AB5] file:px-3 file:py-1.5 file:rounded-lg file:text-xs file:font-semibold">
                        </div>
                    </div>

                    <!-- DESKRIPSI -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
                            Deskripsi
                        </label>
                        <textarea name="description" rows="3" placeholder="Masukkan deskripsi produk..."
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:ring-2 focus:ring-[#427AB5] focus:outline-none">{{ old('description') }}</textarea>
                    </div>

                    <!-- BUTTON -->
                    <button type="submit"
                        class="w-full bg-[#427AB5] hover:bg-[#35689c] text-white py-3.5 rounded-xl font-semibold text-sm transition-all duration-300 shadow-lg shadow-blue-100">
                        <i class="fa-solid fa-cloud-arrow-up mr-2"></i>
                        Tambah Produk
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT -->
    <div id="modalEdit" class="fixed inset-0 z-[60] hidden">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-[2rem] w-full max-w-lg shadow-2xl overflow-hidden">

                <!-- HEADER -->
                <div class="px-7 py-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-extrabold text-slate-800">
                            Edit Produk
                        </h3>
                        <p class="text-xs text-slate-400 mt-1">
                            Perbarui informasi produk marketplace
                        </p>
                    </div>

                    <button onclick="document.getElementById('modalEdit').classList.add('hidden')"
                        class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-red-500 hover:text-white text-slate-500 transition-all flex items-center justify-center">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                <!-- FORM -->
                <form id="editForm" method="POST" enctype="multipart/form-data" class="p-7 space-y-5">
                    @csrf
                    @method('PUT')
                    <!-- NAMA -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
                            Nama Produk
                        </label>
                        <input type="text" name="name" id="edit_name" placeholder="Masukkan nama produk"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:ring-2 focus:ring-[#427AB5] focus:outline-none">
                    </div>

                    <!-- GRID -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- HARGA -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
                                Harga
                            </label>
                            <input type="number" name="price" id="edit_price" placeholder="75000"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:ring-2 focus:ring-[#427AB5] focus:outline-none">
                        </div>

                        <!-- FOTO -->
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
                                Ganti Foto
                            </label>
                            <input type="file" name="image"
                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5 text-sm focus:ring-2 focus:ring-[#427AB5] focus:outline-none file:mr-3 file:border-0 file:bg-[#427AB5]/10 file:text-[#427AB5] file:px-3 file:py-1.5 file:rounded-lg file:text-xs file:font-semibold">
                        </div>
                    </div>

                    <!-- DESKRIPSI -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">
                            Deskripsi
                        </label>
                        <textarea name="description" id="edit_description" rows="3" placeholder="Masukkan deskripsi produk..."
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:ring-2 focus:ring-[#427AB5] focus:outline-none"></textarea>
                    </div>

                    <!-- BUTTON -->
                    <button type="submit"
                        class="w-full bg-[#427AB5] hover:bg-[#35689c] text-white py-3.5 rounded-xl font-semibold text-sm transition-all duration-300 shadow-lg shadow-blue-100">
                        <i class="fa-solid fa-floppy-disk mr-2"></i>
                        Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openEditModal(product) {

            // ACTION FORM
            const form = document.getElementById('editForm');
            form.action = `/admin/product/${product.id}`;

            // SET VALUE
            document.getElementById('edit_name').value = product.name;
            document.getElementById('edit_price').value = product.price;
            document.getElementById('edit_description').value = product.description;

            // OPEN MODAL
            document.getElementById('modalEdit').classList.remove('hidden');
        }
    </script>

@endsection
