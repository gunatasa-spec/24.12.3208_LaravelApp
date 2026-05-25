@extends('layouts.app')

@section('content')

<!-- Hero Section -->
<section class="max-w-7xl mx-auto px-6 py-20 flex flex-col md:flex-row items-center gap-12">
    <div class="flex-1 space-y-8">
        <span class="inline-block px-4 py-1.5 bg-indigo-100 text-indigo-700 rounded-full text-sm font-bold uppercase tracking-wider">
            #1 Event Platform
        </span>

        <h1 class="text-5xl md:text-7xl font-extrabold leading-tight">
            Temukan & Pesan <span class="text-indigo-600">Tiket Event</span> Impianmu.
        </h1>

        <p class="text-lg text-slate-500 max-w-lg leading-relaxed">
            Dari konser musik hingga workshop teknologi, semua ada di genggamanmu.
        </p>

        <div class="flex gap-4">
            <a href="#events"
               class="px-8 py-4 bg-indigo-600 text-white rounded-2xl font-bold text-lg">
                Mulai Jelajah
            </a>
        </div>
    </div>

    <div class="flex-1">
        <img src="{{ asset('assets/concert.png') }}"
             class="rounded-[2rem] shadow-2xl w-full object-cover">
    </div>
</section>

<!-- Events -->
<section id="events" class="max-w-7xl mx-auto px-6 py-20">

    <!-- Header -->
    <div class="flex justify-between items-end mb-12">
        <div>
            <h2 class="text-3xl font-extrabold mb-2">Event Terdekat</h2>
            <p class="text-slate-500 font-medium">Jangan sampai ketinggalan acara seru minggu ini!</p>
        </div>
    </div>

    <!-- FILTER -->
    <div class="mb-10 flex flex-wrap gap-3 justify-center">

        <a href="/"
           class="px-4 py-2 rounded-xl font-semibold transition
           {{ request('category') ? 'bg-gray-200' : 'bg-indigo-600 text-white' }}">
            Semua Kategori
        </a>

        @foreach($categories as $cat)
            <a href="/?category={{ $cat->slug }}"
               class="px-4 py-2 rounded-xl font-semibold transition
               {{ request('category') == $cat->slug ? 'bg-indigo-600 text-white' : 'bg-indigo-100 text-indigo-700' }}">
                {{ $cat->name }}
            </a>
        @endforeach

    </div>

    <!-- Kategori Platform -->
    <section id="categories" class="mb-16 text-center">
        <h3 class="text-2xl font-bold mb-4">Kategori Event di AmikomEventHub</h3>
        <p class="text-slate-500 max-w-2xl mx-auto mb-6">
            Platform kami mendukung berbagai kategori event, mulai dari musik, teknologi, workshop, sampai komunitas.
            Temukan kategori favoritmu dan pesan tiket dengan cepat.
        </p>
        <div class="flex flex-wrap justify-center gap-3">
            @foreach($categories as $cat)
                <span class="px-4 py-2 rounded-full bg-slate-100 text-slate-700 font-medium">
                    {{ $cat->name }}
                </span>
            @endforeach
        </div>
    </section>

    <!-- GRID -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">

        <!-- ========================= -->
        <!-- 🔵 EVENT STATIS (JANGAN DIHAPUS) -->
        <!-- ========================= -->

        <!-- Card 1 -->
        <div class="group bg-white rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl overflow-hidden">
            <div class="relative aspect-[3/4]">
                <img src="{{ asset('assets/concert.png') }}" class="w-full h-full object-cover">
                <div class="absolute top-4 left-4 bg-white px-3 py-1 text-xs font-bold text-indigo-600 rounded">
                    Musik
                </div>
            </div>
            <div class="p-6">
                <h3 class="text-xl font-bold mb-2">Jazz Night 2024</h3>
                <p class="text-sm text-gray-500 mb-3">16 November 2024</p>
                <div class="flex justify-between">
                    <span class="text-xl font-bold text-indigo-600">Rp 150rb</span>
                    <a href="#" class="text-indigo-600">Detail</a>
                </div>
            </div>
        </div>

        <!-- Card 2 -->
        <div class="group bg-white rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl overflow-hidden">
            <div class="relative aspect-[3/4]">
                <img src="{{ asset('assets/workshop.png') }}" class="w-full h-full object-cover">
                <div class="absolute top-4 left-4 bg-white px-3 py-1 text-xs font-bold text-indigo-600 rounded">
                    Technology
                </div>
            </div>
            <div class="p-6">
                <h3 class="text-xl font-bold mb-2">AI & Future</h3>
                <p class="text-sm text-gray-500 mb-3">26 October 2024</p>
                <div class="flex justify-between">
                    <span class="text-xl font-bold text-indigo-600">Rp 50rb</span>
                    <a href="#" class="text-indigo-600">Detail</a>
                </div>
            </div>
        </div>

        <!-- Card 3 -->
        <div class="group bg-white rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl overflow-hidden">
            <div class="relative aspect-[3/4]">
                <img src="{{ asset('assets/hackathon.png') }}" class="w-full h-full object-cover">
                <div class="absolute top-4 left-4 bg-white px-3 py-1 text-xs font-bold text-indigo-600 rounded">
                    Coding
                </div>
            </div>
            <div class="p-6">
                <h3 class="text-xl font-bold mb-2">Hackathon 2024</h3>
                <p class="text-sm text-gray-500 mb-3">18-20 October 2024</p>
                <div class="flex justify-between">
                    <span class="text-xl font-bold text-indigo-600">Gratis</span>
                    <a href="#" class="text-indigo-600">Detail</a>
                </div>
            </div>
        </div>

        <!-- ========================= -->
        <!-- 🟢 EVENT DINAMIS -->
        <!-- ========================= -->

        @forelse($events as $event)
            <div class="group bg-white rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl overflow-hidden">

                <div class="relative aspect-[3/4]">
<img src="{{ $event->poster_url }}"
                         class="w-full h-full object-cover">
                    
                    <div class="absolute top-4 left-4 bg-white px-3 py-1 text-xs font-bold text-indigo-600 rounded">
                        {{ $event->category->name ?? 'Tanpa Kategori' }}
                    </div>
                </div>

                <div class="p-6">
                    <h3 class="text-xl font-bold mb-2">
                        {{ $event->title }}
                    </h3>

                    <p class="text-sm text-gray-500 mb-3">
                        {{ \Carbon\Carbon::parse($event->date)->format('d M Y H:i') }}
                    </p>

                    <div class="flex justify-between">
                        <span class="text-xl font-bold text-indigo-600">
                            Rp {{ number_format($event->price, 0, ',', '.') }}
                        </span>

                        <a href="{{ route('event.show', $event) }}" class="text-indigo-600">
                            Detail
                        </a>
                    </div>
                </div>

            </div>
        @empty
            <p class="col-span-3 text-center text-gray-500">
                Tidak ada event
            </p>
        @endforelse

    </div>

</section>

<!-- Partners -->
<section id="partners" class="max-w-7xl mx-auto px-6 py-20">
    <div class="text-center mb-12">
        <h2 class="text-3xl font-extrabold mb-3">Partner Resmi AmikomEventHub</h2>
        <p class="text-slate-500 max-w-2xl mx-auto">
            Kami bekerja bersama partner terpercaya untuk menghadirkan event berkualitas bagi pengguna.
        </p>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-6">
        @forelse($partners as $partner)
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 flex flex-col items-center gap-4 text-center">
                <img src="{{ asset('uploads/'.$partner->logo_url) }}" alt="Logo {{ $partner->name }}"
                     class="h-24 object-contain">
                <div class="text-lg font-semibold text-slate-800">{{ $partner->name }}</div>
            </div>
        @empty
            <div class="col-span-full text-center text-slate-500 py-10 bg-white rounded-3xl border border-slate-100">
                Belum ada partner tersedia.
            </div>
        @endforelse
    </div>
</section>

<section id="about" class="bg-slate-100 py-20">
    <div class="max-w-7xl mx-auto px-6 text-center">
        <h2 class="text-3xl font-extrabold mb-4">Tentang Kami</h2>
        <p class="text-slate-600 max-w-3xl mx-auto leading-relaxed">
            AmikomEventHub adalah platform event untuk menyatukan komunitas, pelajar, dan penyelenggara.
            Kami memudahkan pengguna mencari event, memesan tiket, dan mendapatkan informasi kategori terbaik.
        </p>
    </div>
</section>

@endsection