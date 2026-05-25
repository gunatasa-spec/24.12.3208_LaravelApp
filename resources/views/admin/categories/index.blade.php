@extends('layouts.admin')

@section('content')

<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl font-bold">Manajemen Kategori</h1>
        <p class="text-slate-500">Tambah, edit, dan hapus kategori event di panel admin.</p>
    </div>

    <div class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
        <form action="{{ route('admin.categories.index') }}" method="GET" class="flex gap-2 w-full sm:w-auto">
            <input type="text" name="search" value="{{ old('search', $search ?? '') }}" placeholder="Cari kategori..."
                class="w-full sm:w-72 px-4 py-2 border rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500"
            >
            <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-xl font-semibold hover:bg-slate-900">
                Cari
            </button>
        </form>

        <form action="{{ route('admin.categories.store') }}" method="POST" class="flex flex-col sm:flex-row gap-3 w-full sm:w-auto">
            @csrf
            <input type="text" name="name" value="{{ old('name') }}" placeholder="Nama kategori"
                class="w-full sm:w-72 px-4 py-2 border rounded-xl focus:outline-none focus:ring-2 focus:ring-indigo-500"
                required>
            <button type="submit" class="bg-indigo-600 text-white px-5 py-2 rounded-xl font-semibold hover:bg-indigo-700">
                Tambah Kategori
            </button>
        </form>
    </div>
</div>

@if(session('success'))
    <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 p-4 text-emerald-700">
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="mb-6 rounded-2xl bg-rose-50 border border-rose-200 p-4 text-rose-700">
        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="mb-6 rounded-2xl bg-yellow-50 border border-yellow-200 p-4 text-yellow-700">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="bg-white rounded-2xl shadow-sm border overflow-hidden">
    <table class="w-full text-left">
        <thead class="bg-slate-100 text-sm uppercase text-slate-500">
            <tr>
                <th class="px-6 py-3">ID</th>
                <th class="px-6 py-3">Nama Kategori</th>
                <th class="px-6 py-3">Dibuat</th>
                <th class="px-6 py-3">Diperbarui</th>
                <th class="px-6 py-3">Aksi</th>
            </tr>
        </thead>

        <tbody class="divide-y">
            @forelse($categories as $category)
                <tr>
                    <td class="px-6 py-4 font-medium text-slate-700">{{ $category->id }}</td>
                    <td class="px-6 py-4">{{ $category->name }}</td>
                    <td class="px-6 py-4 text-slate-500">{{ $category->created_at->format('d M Y H:i') }}</td>
                    <td class="px-6 py-4 text-slate-500">{{ $category->updated_at->format('d M Y H:i') }}</td>
                    <td class="px-6 py-4 flex flex-col sm:flex-row gap-2">
                        <button type="button"
                            data-id="{{ $category->id }}"
                            data-name="{{ $category->name }}"
                            data-action="{{ route('admin.categories.update', $category) }}"
                            class="edit-button bg-yellow-400 px-4 py-2 rounded-xl text-slate-900 font-semibold hover:bg-yellow-300">
                            Edit
                        </button>

                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST"
                            onsubmit="return confirm('Yakin ingin menghapus kategori ini?');"
                            class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="bg-red-500 px-4 py-2 rounded-xl text-white font-semibold hover:bg-red-600">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-10 text-center text-slate-500">
                        Belum ada kategori.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div id="editModal" class="fixed inset-0 hidden items-center justify-center bg-black/40 p-4 z-50">
    <div class="w-full max-w-lg rounded-3xl bg-white shadow-2xl overflow-hidden">
        <div class="p-6">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h2 class="text-xl font-bold">Edit Kategori</h2>
                    <p class="text-slate-500">Ubah nama kategori yang sudah ada.</p>
                </div>
                <button type="button" id="closeModal"
                    class="text-slate-400 hover:text-slate-700 text-3xl leading-none">&times;</button>
            </div>

            <form id="editForm" method="POST" action="">
                @csrf
                @method('PUT')

                <label class="block text-sm font-medium text-slate-700">Nama Kategori</label>
                <input id="editName" type="text" name="name" required
                    class="mt-2 w-full rounded-2xl border px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500"
                    placeholder="Masukkan nama kategori">

                <div class="mt-6 flex justify-end gap-3">
                    <button type="button" id="cancelModal"
                        class="rounded-2xl border border-slate-300 px-5 py-2 text-slate-700 hover:bg-slate-50">
                        Batal
                    </button>
                    <button type="submit"
                        class="rounded-2xl bg-indigo-600 px-5 py-2 text-white font-semibold hover:bg-indigo-700">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    document.querySelectorAll('.edit-button').forEach(button => {
        button.addEventListener('click', () => {
            const modal = document.getElementById('editModal');
            const form = document.getElementById('editForm');
            const nameInput = document.getElementById('editName');

            form.action = button.dataset.action;
            nameInput.value = button.dataset.name;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });

    document.getElementById('closeModal').addEventListener('click', () => {
        const modal = document.getElementById('editModal');
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    });

    document.getElementById('cancelModal').addEventListener('click', () => {
        const modal = document.getElementById('editModal');
        modal.classList.remove('flex');
        modal.classList.add('hidden');
    });

    document.getElementById('editModal').addEventListener('click', event => {
        if (event.target.id === 'editModal') {
            const modal = document.getElementById('editModal');
            modal.classList.remove('flex');
            modal.classList.add('hidden');
        }
    });
</script>

@endsection