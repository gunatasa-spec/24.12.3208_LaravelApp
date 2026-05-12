@extends('layouts.admin')

@section('content')

<h1>Edit Partner</h1>

<form action="{{ route('partners.update', $partner->id) }}" method="POST" enctype="multipart/form-data">

    @csrf
    @method('PUT')

    <div>
        <label>Nama Partner</label>
        <input type="text" name="name" value="{{ $partner->name }}">
    </div>

    <br>

    <div>
        <img src="{{ asset('uploads/'.$partner->logo_url) }}" width="150">
    </div>

    <br>

    <div>
        <label>Logo Baru</label>
        <input type="file" name="logo_url">
    </div>

    <br>

    <button type="submit">
        Update
    </button>

</form>

@endsection