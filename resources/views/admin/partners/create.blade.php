@extends('layouts.admin')

@section('content')

<h1 class="text-2xl font-bold mb-6">Tambah Partner</h1>

@if($errors->any())
    <div class="mb-6 rounded-2xl bg-yellow-50 border border-yellow-200 p-4 text-yellow-700">
        <ul class="list-disc pl-5">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('partners.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 max-w-xl">
    @csrf

    <div>
        <label class="block text-sm font-medium text-slate-700">Nama Partner</label>
        <input type="text" name="name" value="{{ old('name') }}"
            class="mt-2 w-full rounded-2xl border px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500"
            placeholder="Masukkan nama partner" required>
    </div>

    <div>
        <label class="block text-sm font-medium text-slate-700">Logo</label>
        <input type="file" name="logo_url" accept="image/*"
            class="mt-2 w-full rounded-2xl border px-4 py-3 focus:outline-none focus:ring-2 focus:ring-indigo-500" required>
    </div>

    <button type="submit" class="rounded-2xl bg-indigo-600 px-6 py-3 text-white font-semibold hover:bg-indigo-700">
        Simpan
    </button>
</form>

@endsection