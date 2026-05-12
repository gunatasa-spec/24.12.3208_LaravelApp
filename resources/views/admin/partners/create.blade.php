@extends('layouts.admin')

@section('content')

<h1>Tambah Partner</h1>

<form action="{{ route('partners.store') }}" method="POST" enctype="multipart/form-data">

    @csrf

    <div>
        <label>Nama Partner</label>
        <input type="text" name="name">
    </div>

    <br>

    <div>
        <label>Logo</label>
        <input type="file" name="logo_url">
    </div>

    <br>

    <button type="submit">
        Simpan
    </button>

</form>

@endsection