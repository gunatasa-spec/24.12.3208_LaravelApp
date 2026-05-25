@extends('layouts.admin')

@section('content')

<style>

.title{
    font-size: 32px;
    font-weight: bold;
    margin-bottom: 10px;
}

.top-bar{
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}

.add-btn{
    background: #4f46e5;
    color: white;
    padding: 12px 20px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

.add-btn:hover{
    background: #3730a3;
}

.container{
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
    gap: 25px;
}

.card{
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.card:hover{
    transform: translateY(-5px);
}

.card img{
    width: 100%;
    height: 220px;
    object-fit: contain;
    background: #f3f4f6;
    padding: 20px;
}

.card-body{
    padding: 20px;
    text-align: center;
}

.partner-name{
    font-size: 20px;
    font-weight: bold;
    margin-bottom: 15px;
    color: #111827;
}

.button-group{
    display: flex;
    justify-content: center;
    gap: 10px;
}

.btn{
    padding: 10px 16px;
    border: none;
    border-radius: 8px;
    color: white;
    cursor: pointer;
    text-decoration: none;
    font-size: 14px;
    font-weight: bold;
    transition: 0.3s;
}

.edit{
    background: #3b82f6;
}

.edit:hover{
    background: #2563eb;
}

.delete{
    background: #111827;
}

.delete:hover{
    background: #000000;
}

.empty{
    padding: 40px;
    text-align: center;
    background: white;
    border-radius: 20px;
    color: gray;
}

</style>

<div class="top-bar">

    <div>
        <div class="title">Partner Management</div>
        <p>Kelola data partner event dengan mudah</p>
    </div>

    <form action="{{ route('partners.index') }}" method="GET" class="flex items-center gap-3">
        <input type="text" name="search" value="{{ old('search', $search ?? '') }}" placeholder="Cari partner..."
            class="rounded-2xl border px-4 py-2 text-slate-800 focus:outline-none focus:ring-2 focus:ring-indigo-500" />
        <button type="submit" class="rounded-2xl bg-slate-800 px-5 py-2 text-white font-bold hover:bg-slate-900">
            Cari
        </button>
    </form>

    <a href="{{ route('partners.create') }}" class="add-btn">
        + Tambah Partner
    </a>

</div>

@if(session('success'))
    <div class="mb-6 rounded-2xl bg-emerald-50 border border-emerald-200 p-4 text-emerald-700">
        {{ session('success') }}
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

<div class="container">

@forelse($partners as $partner)

    <div class="card">

        <img src="{{ asset('uploads/'.$partner->logo_url) }}">

        <div class="card-body">

            <div class="partner-name">
                {{ $partner->name }}
            </div>

            <div class="button-group">

                <a href="{{ route('partners.edit', $partner->id) }}" class="btn edit">
                    Edit
                </a>

                <form action="{{ route('partners.destroy', $partner->id) }}" method="POST">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn delete">
                        Hapus
                    </button>

                </form>

            </div>

        </div>

    </div>

@empty

    <div class="empty">
        Belum ada data partner
    </div>

@endforelse

</div>

@endsection