@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h1>Dashboard pengelolaan</h1>
    <p class="muted">
        Masuk sebagai <strong>{{ auth()->user()->name }}</strong>
        dengan role <strong>{{ auth()->user()->role }}</strong>.
    </p>

    <div class="stats">
        <div class="card"><div class="muted">Total campaign</div><div class="num">{{ $totalCampaign }}</div></div>
        <div class="card"><div class="muted">Total donasi</div><div class="num">{{ $totalDonasi }}</div></div>
        <div class="card"><div class="muted">Menunggu verifikasi</div><div class="num">{{ $menunggu }}</div></div>
        <div class="card"><div class="muted">Dana terverifikasi</div><div class="num">Rp {{ number_format($terkumpul, 0, ',', '.') }}</div></div>
    </div>

    <div class="grid">
        @if (auth()->user()->isAdmin())
            <div class="card">
                <h3>Kelola campaign</h3>
                <p class="muted">Modul Campaign: CRUD synchronous dengan upload gambar. Khusus admin.</p>
                <a href="{{ route('manage.campaigns.index') }}" class="btn">Buka</a>
            </div>
        @endif

        <div class="card">
            <h3>Kelola donasi</h3>
            <p class="muted">Modul Donation: CRUD AJAX dengan upload bukti pembayaran.
                @if (! auth()->user()->isAdmin()) Petugas bisa menambah dan mengubah, tetapi tidak bisa menghapus. @endif
            </p>
            <a href="{{ route('manage.donations.index') }}" class="btn">Buka</a>
        </div>
    </div>
@endsection
