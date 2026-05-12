@extends('layouts.admin')

@section('title', 'Manajemen Pengguna')

@section('content')

    <!-- HEADER -->
    <header
        class="bg-white border-b border-slate-200 sticky top-0 z-30 px-10 py-7 flex flex-col md:flex-row md:items-center md:justify-between gap-5">
        <div>
            <h2 class="text-3xl font-extrabold text-slate-800 tracking-tight">Manajemen Pengguna</h2>
            <p class="text-slate-400 text-sm mt-1">Kelola akses dan data seluruh pengguna marketplace.</p>
        </div>
    </header>

    <!-- CONTENT -->
    <div class="p-10">
        @if (session('success'))
            <div class="mb-6 bg-emerald-50 border border-emerald-200 text-emerald-700 px-5 py-4 rounded-2xl font-medium">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-[2rem] border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-8 py-6 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-2xl font-extrabold text-slate-800">Daftar Pengguna</h3>
                <div class="bg-[#427AB5]/5 border border-[#427AB5]/10 px-6 py-3 rounded-[1.5rem]">
                    <p class="text-[12px] font-bold text-slate-400 uppercase tracking-widest">Total: {{ $users->count() }}
                        Pengguna</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead
                        class="bg-slate-50 text-slate-500 text-[11px] uppercase tracking-[3px] border-b border-slate-100">
                        <tr>
                            <th class="px-8 py-5">User</th>
                            <th class="px-8 py-5">Email</th>
                            <th class="px-8 py-5 text-center">Role</th>
                            <th class="px-8 py-5 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($users as $user)
                            <tr class="hover:bg-slate-50 transition-all duration-300">
                                <td class="px-8 py-6 font-bold text-slate-800">{{ $user->name }}</td>
                                <td class="px-8 py-6 text-slate-500 text-sm">{{ $user->email }}</td>
                                <td class="px-8 py-6 text-center">
                                    <span
                                        class="px-4 py-2 rounded-xl text-[11px] font-bold uppercase tracking-wider
                                        {{ $user->role === 'admin' ? 'bg-purple-50 text-purple-600' : 'bg-blue-50 text-blue-600' }}">
                                        {{ $user->role }}
                                    </span>
                                </td>
                                <td class="px-8 py-6">
                                    <div class="flex justify-center gap-3">
                                        <button onclick="openEditUserModal({{ json_encode($user) }})"
                                            class="w-11 h-11 rounded-2xl bg-[#427AB5]/10 text-[#427AB5] hover:bg-[#427AB5] hover:text-white transition-all duration-300 flex items-center justify-center">
                                            <i class="fa-solid fa-pen"></i>
                                        </button>

                                        <button onclick="openDeleteUserModal({{ $user->id }}, '{{ $user->name }}')"
                                            class="w-11 h-11 rounded-2xl bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all duration-300 flex items-center justify-center">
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

    <!-- Modal Edit User -->
    <div id="modalEditUser" class="fixed inset-0 z-[60] hidden">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-[2rem] w-full max-w-md shadow-2xl overflow-hidden">

                <!-- Modal Header -->
                <div class="px-7 py-5 border-b border-slate-100 flex items-center justify-between">
                    <div>
                        <h3 class="text-xl font-extrabold text-slate-800">Edit Akses</h3>
                        <p class="text-xs text-slate-400 mt-1">Ubah peran atau role pengguna ini</p>
                    </div>
                    <button onclick="document.getElementById('modalEditUser').classList.add('hidden')"
                        class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-red-500 hover:text-white text-slate-500 transition-all flex items-center justify-center">
                        <i class="fa-solid fa-xmark text-sm"></i>
                    </button>
                </div>

                <!-- Form -->
                <form id="editUserForm" method="POST" class="p-7 space-y-6">
                    @csrf @method('PUT')

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Nama
                            Pengguna</label>
                        <input type="text" id="edit_name" disabled
                            class="w-full rounded-xl border border-slate-100 bg-slate-50 px-4 py-3 text-sm text-slate-400 cursor-not-allowed">
                    </div>

                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-500 mb-2">Pilih Role
                            Baru</label>
                        <select name="role" id="edit_role"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:ring-2 focus:ring-[#427AB5] focus:outline-none transition-all">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                    </div>

                    <button type="submit"
                        class="w-full bg-[#427AB5] hover:bg-[#35689c] text-white py-4 rounded-xl font-semibold text-sm transition-all duration-300 shadow-lg shadow-blue-100">
                        <i class="fa-solid fa-floppy-disk mr-2"></i> Simpan Perubahan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Hapus -->
    <div id="modalDeleteUser" class="fixed inset-0 z-[60] hidden">
        <div class="absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>
        <div class="absolute inset-0 flex items-center justify-center p-4">
            <div class="bg-white rounded-[2.5rem] w-full max-w-sm shadow-2xl overflow-hidden">
                <div class="p-8 text-center">
                    <div class="w-20 h-20 bg-red-50 text-red-500 rounded-3xl flex items-center justify-center mx-auto mb-6">
                        <i class="fa-solid fa-triangle-exclamation text-3xl"></i>
                    </div>
                    <h3 class="text-2xl font-extrabold text-slate-800 mb-2">Hapus Pengguna?</h3>
                    <p class="text-slate-500 text-sm mb-8 leading-relaxed">
                        Anda yakin ingin menghapus <span id="deleteUserName" class="font-bold text-slate-800"></span>?
                        Tindakan ini tidak dapat dibatalkan.
                    </p>

                    <form id="deleteUserForm" method="POST" class="flex gap-3">
                        @csrf @method('DELETE')
                        <button type="button" onclick="document.getElementById('modalDeleteUser').classList.add('hidden')"
                            class="flex-1 bg-slate-100 text-slate-600 py-4 rounded-2xl font-bold text-sm hover:bg-slate-200 transition-all">
                            Batal
                        </button>
                        <button type="submit"
                            class="flex-1 bg-red-500 text-white py-4 rounded-2xl font-bold text-sm hover:bg-red-600 shadow-lg shadow-red-100 transition-all">
                            Ya, Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function openEditUserModal(user) {
            const form = document.getElementById('editUserForm');
            form.action = `/admin/users/${user.id}`;

            // Mengisi data ke input modal
            document.getElementById('edit_name').value = user.name;
            document.getElementById('edit_role').value = user.role;

            document.getElementById('modalEditUser').classList.remove('hidden');
        }

        function openDeleteUserModal(id, name) {
            const form = document.getElementById('deleteUserForm');
            form.action = `/admin/users/${id}`;

            document.getElementById('deleteUserName').innerText = name;
            document.getElementById('modalDeleteUser').classList.remove('hidden');
        }

        window.onclick = function(event) {
            const editModal = document.getElementById('modalEditUser');
            const deleteModal = document.getElementById('modalDeleteUser');
            if (event.target == editModal) editModal.classList.add('hidden');
            if (event.target == deleteModal) deleteModal.classList.add('hidden');
        }
    </script>
@endsection
