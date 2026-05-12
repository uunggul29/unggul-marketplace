@extends('layouts.admin')

@section('content')
    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 px-10 py-7 flex justify-between items-center">
        <div>
            <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Manajemen Kategori</h2>
            <p class="text-slate-400 text-sm mt-1">Atur kategori produk marketplace kamu.</p>
        </div>
        <button onclick="document.getElementById('modalAddCategory').classList.remove('hidden')"
            class="bg-[#427AB5] text-white px-7 py-4 rounded-2xl font-semibold shadow-lg transition-all active:scale-95">
            <i class="fa-solid fa-plus mr-2"></i> Tambah Kategori
        </button>
    </header>

    <div class="p-10">
        @if (session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-2xl font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-2xl font-extrabold text-slate-800">Daftar Kategori</h3>
                <div class="bg-[#427AB5]/5 border border-[#427AB5]/10 px-6 py-3 rounded-[1.5rem]">
                    <p class="text-[12px] font-bold text-slate-400 uppercase tracking-widest">Total:
                        {{ $categories->count() }} Kategori</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead
                        class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-[3px] border-b border-slate-100">
                        <tr>
                            <th class="px-8 py-5">Nama</th>
                            <th class="px-8 py-5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($categories as $cat)
                            <tr class="hover:bg-slate-50 transition-all duration-300">
                                <td class="px-8 py-6 font-bold text-slate-800">{{ $cat->name }}</td>
                                <td class="px-8 py-6">
                                    <div class="flex justify-center gap-3">
                                        <button onclick="openEditCategoryModal({{ json_encode($cat) }})"
                                            class="w-11 h-11 rounded-2xl bg-[#427AB5]/10 text-[#427AB5] hover:bg-[#427AB5] hover:text-white flex items-center justify-center transition-all duration-300">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>
                                        <button
                                            onclick="openDeleteCategoryModal({{ $cat->id }}, '{{ $cat->name }}')"
                                            class="w-11 h-11 rounded-2xl bg-red-50 text-red-500 hover:bg-red-500 hover:text-white flex items-center justify-center transition-all duration-300">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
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
    <div id="modalAddCategory" class="fixed inset-0 z-[60] hidden">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-[2rem] w-full max-w-md shadow-2xl overflow-hidden">
                <div class="px-7 py-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-extrabold text-slate-800">Tambah Kategori</h3>
                        <p class="text-xs text-slate-400 mt-1">Buat pengelompokan produk baru</p>
                    </div>
                    <button onclick="document.getElementById('modalAddCategory').classList.add('hidden')"
                        class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-red-500 hover:text-white text-slate-500 transition-all flex items-center justify-center">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <form action="{{ route('admin.category.store') }}" method="POST" class="p-7 space-y-5">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-2 tracking-wider">Nama
                            Kategori</label>
                        <input type="text" name="name" required placeholder="Contoh: Elektronik"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:ring-2 focus:ring-[#427AB5] outline-none">
                    </div>
                    <button type="submit"
                        class="w-full bg-[#427AB5] text-white py-4 rounded-xl font-semibold text-sm shadow-lg shadow-blue-100 hover:bg-[#35689c]">
                        Simpan Kategori
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL EDIT -->
    <div id="modalEditCategory" class="fixed inset-0 z-[60] hidden">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-[2rem] w-full max-w-md shadow-2xl overflow-hidden">
                <div class="px-7 py-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-extrabold text-slate-800">Edit Kategori</h3>
                        <p class="text-xs text-slate-400 mt-1">Ubah nama kategori yang sudah ada</p>
                    </div>
                    <button onclick="document.getElementById('modalEditCategory').classList.add('hidden')"
                        class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-red-500 hover:text-white text-slate-500 transition-all flex items-center justify-center">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                <form id="editCategoryForm" method="POST" class="p-7 space-y-5">
                    @csrf @method('PUT')
                    <div>
                        <label class="block text-xs font-bold uppercase text-slate-500 mb-2 tracking-wider">Nama
                            Kategori</label>
                        <input type="text" name="name" id="edit_category_name" required
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:ring-2 focus:ring-[#427AB5] outline-none">
                    </div>
                    <button type="submit"
                        class="w-full bg-[#427AB5] text-white py-4 rounded-xl font-semibold text-sm shadow-lg shadow-blue-100 hover:bg-[#35689c]">
                        Perbarui Kategori
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- MODAL HAPUS -->
    <div id="modalDeleteCategory" class="fixed inset-0 z-[60] hidden">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-[2.5rem] w-full max-w-sm shadow-2xl overflow-hidden">
                <div class="p-8 text-center">
                    <div class="w-20 h-20 bg-red-50 text-red-500 rounded-3xl flex items-center justify-center mx-auto mb-6">
                        <i class="fa-solid fa-triangle-exclamation text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-extrabold text-slate-800 mb-2">Hapus Kategori?</h3>
                    <p class="text-slate-500 text-sm mb-8">
                        Menghapus kategori <span id="deleteCategoryName" class="font-bold text-slate-800"></span> dapat
                        mempengaruhi produk yang terkait.
                    </p>

                    <form id="deleteCategoryForm" method="POST" class="flex gap-3">
                        @csrf @method('DELETE')
                        <button type="button"
                            onclick="document.getElementById('modalDeleteCategory').classList.add('hidden')"
                            class="flex-1 bg-slate-100 text-slate-600 py-4 rounded-2xl font-bold text-sm hover:bg-slate-200 transition-all">
                            Batal
                        </button>
                        <button type="submit"
                            class="flex-1 bg-red-500 text-white py-4 rounded-2xl font-bold text-sm hover:bg-red-600 shadow-lg shadow-red-100">
                            Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openEditCategoryModal(category) {
            const form = document.getElementById('editCategoryForm');
            // Menyesuaikan URL action dengan rute admin.category.update
            form.action = `/admin/categories/${category.id}`;
            document.getElementById('edit_category_name').value = category.name;
            document.getElementById('modalEditCategory').classList.remove('hidden');
        }

        function openDeleteCategoryModal(id, name) {
            const form = document.getElementById('deleteCategoryForm');
            // Menyesuaikan URL action dengan rute admin.category.destroy
            form.action = `/admin/categories/${id}`;
            document.getElementById('deleteCategoryName').innerText = name;
            document.getElementById('modalDeleteCategory').classList.remove('hidden');
        }

        window.onclick = function(event) {
            const modals = ['modalAddCategory', 'modalEditCategory', 'modalDeleteCategory'];
            modals.forEach(id => {
                const modal = document.getElementById(id);
                if (event.target == modal) modal.classList.add('hidden');
            });
        }
    </script>
@endsection
