@extends('layouts.app')

@section('title', $campaign->judul)

@section('content')
    <div class="two">
        <section>
            @if ($campaign->image)
                <img src="{{ asset('storage/' . $campaign->image) }}"
                     alt="{{ $campaign->judul }}"
                     style="width:100%; max-height:320px; object-fit:cover; border-radius:10px; margin-bottom:1rem;">
            @endif

            @if ($campaign->kategori)
                <span class="badge badge-warning">{{ $campaign->kategori->label }}</span>
            @endif

            <h1>{{ $campaign->judul }}</h1>
            <p>{{ $campaign->deskripsi }}</p>

            <div class="progress"><div style="width: {{ $campaign->progress }}%"></div></div>
            <p class="muted">
                Terkumpul Rp {{ number_format($campaign->dana_terkumpul, 0, ',', '.') }}
                dari Rp {{ number_format($campaign->target_dana, 0, ',', '.') }}
            </p>

            {{-- HMVC: modul Campaign memanggil widget milik modul Donation --}}
            {!! app(\App\Modules\Donation\Controllers\DonationWidgetController::class)->recentDonors($campaign) !!}
        </section>

        <aside class="card">
            {!! app(\App\Modules\Donation\Controllers\DonationWidgetController::class)->form($campaign) !!}
        </aside>
    </div>
@endsection
