@extends('layouts.app')
@section('content')
<div class="container py-4 text-white">
    <h2>Detail Pendaftaran</h2>
    <div class="card bg-dark p-4">
        <p>Nama: {{ $pendaftaran->user->name }}</p>
        <p>Keluhan: {{ $pendaftaran->keluhan }}</p>
        <p>Status: {{ $pendaftaran->status }}</p>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection