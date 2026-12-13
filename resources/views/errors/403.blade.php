@extends('layouts.app')

@section('title', 'Akses ditolak')

@section('content')
    <div class="card" style="max-width:520px; margin:2rem auto; text-align:center;">
        <h1 style="margin-top:0;">403</h1>
        <p>{{ $exception->getMessage() ?: 'Anda tidak memiliki akses ke halaman ini.' }}</p>
        <a href="{{ route('home') }}" class="btn">Kembali ke beranda</a>
    </div>
@endsection
