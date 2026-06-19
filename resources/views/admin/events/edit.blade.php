@extends('layouts.admin')

@section('content')
<!-- Error Modal -->
@if ($errors->any())
<div id="errorModal" class="fixed inset-0 bg-black/50 backdrop-blur-sm flex items-center justify-center z-50 animate-fade-in">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full mx-4 animate-slide-up">
        <!-- Modal Header -->
        <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4 rounded-t-2xl flex items-center gap-3">
            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <h3 class="text-lg font-bold text-white">Validasi Gagal</h3>
        </div>

        <!-- Modal Body -->
        <div class="px-6 py-4">
            <p class="text-sm text-gray-600 mb-4">Silakan periksa kembali data Anda:</p>
            <ul class="space-y-2">
                @foreach ($errors->all() as $error)
                <li class="flex items-start gap-2 text-sm text-gray-700">
                    <svg class="w-4 h-4 text-red-500 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                            clip-rule="evenodd" />
                    </svg>
                    <span>{{ $error }}</span>
                </li>
                @endforeach
            </ul>
        </div>

        <!-- Modal Footer -->
        <div class="bg-gray-50 px-6 py-4 rounded-b-2xl border-t border-gray-200 text-right">
            <button type="button" onclick="document.getElementById('errorModal').close()"
                class="px-6 py-2 bg-indigo-600 text-white rounded-lg font-semibold hover:bg-indigo-700 transition">
                Tutup
            </button>
        </div>
    </div>
</div>

<style>
    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    @keyframes slideUp {
        from {
            transform: translateY(20px);
            opacity: 0;
        }

        to {
            transform: translateY(0);
            opacity: 1;
        }
    }

    .animate-fade-in {
        animation: fadeIn 0.3s ease-out;
    }

    .animate-slide-up {
        animation: slideUp 0.3s ease-out;
    }
</style>

<script>
    // Auto-open modal jika ada error
    document.addEventListener('DOMContentLoaded', function() {
        const modal = document.getElementById('errorModal');
        if (modal) {
            modal.showModal();
        }
    });
</script>
@endif

<div class="p-6 max-w-4xl mx-auto">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">
        Menyunting Pengaturan Event
    </h2>

    <form action="{{ route('admin.events.update', $event->id) }}"
        method="POST"
        enctype="multipart/form-data"
        class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">

        @csrf
        @method('PUT')

        {{-- Judul --}}
        <div class="mb-4">
            <label class="block mb-2 font-medium text-gray-700">Judul Event</label>
            <input type="text" name="title"
                value="{{ old('title', $event->title) }}"
                class="w-full border border-gray-300 p-2.5 rounded focus:ring focus:ring-blue-200"
                required>
        </div>

        {{-- Kategori --}}
        <div class="mb-4">
            <label class="block mb-2 font-medium text-gray-700">Kategori Event</label>
            <select name="category_id"
                class="w-full border border-gray-300 p-2.5 rounded"
                required>
                @foreach($categories as $category)
                <option value="{{ $category->id }}"
                    {{ old('category_id', $event->category_id) == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
                @endforeach
            </select>
        </div>

        {{-- Deskripsi --}}
        <div class="mb-4">
            <label class="block mb-2 font-medium text-gray-700">Deskripsi Pendek</label>
            <textarea name="description"
                class="w-full border border-gray-300 p-2.5 rounded"
                rows="3"
                required>{{ old('description', $event->description) }}</textarea>
        </div>

        {{-- Grid --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-4">
            <div>
                <label class="block mb-2 font-medium text-gray-700">Tanggal & Waktu</label>
                <input type="datetime-local" name="date"
                    value="{{ old('date', $event->date ? $event->date->format('Y-m-d\TH:i') : '') }}"
                    class="w-full border border-gray-300 p-2.5 rounded"
                    required>
            </div>

            <div>
                <label class="block mb-2 font-medium text-gray-700">Harga Tiket (Rp)</label>
                <input type="number" name="price"
                    value="{{ old('price', $event->price) }}"
                    min="0"
                    class="w-full border border-gray-300 p-2.5 rounded @error('price') border-red-500 @enderror"
                    required>
                @error('price')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block mb-2 font-medium text-gray-700">Kapasitas Stok</label>
                <input type="number" name="stock"
                    value="{{ old('stock', $event->stock) }}"
                    min="1"
                    class="w-full border border-gray-300 p-2.5 rounded @error('stock') border-red-500 @enderror"
                    required>
                @error('stock')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        {{-- Lokasi --}}
        <div class="mb-4">
            <label class="block mb-2 font-medium text-gray-700">Lokasi / Gedung</label>
            <input type="text" name="location"
                value="{{ old('location', $event->location) }}"
                class="w-full border border-gray-300 p-2.5 rounded"
                required>
        </div>

        {{-- Poster --}}
        <div class="mb-6">
            <label class="block mb-2 font-medium text-gray-700">Poster Event</label>
            <input type="file" name="poster_path"
                accept="image/*"
                class="w-full border border-gray-300 p-2.5 rounded">
        </div>

        {{-- Submit --}}
        <div class="flex justify-end border-t pt-4">
            <button type="submit"
                class="bg-blue-600 text-white px-8 py-2.5 rounded font-semibold hover:bg-blue-700 shadow-md">
                Simpan Perubahan
            </button>
        </div>

    </form>
</div>
@endsection