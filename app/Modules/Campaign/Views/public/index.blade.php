
@extends('layouts.app')

@section('title', 'Campaign')

@section('content')

    <div class="campaign-heading">
        <h1>Campaign donasi</h1>
        <p>
            Mari bersama-sama membantu sesama dan menciptakan perubahan.
        </p>
    </div>

    @if ($campaigns->isNotEmpty())

        <div class="campaign-grid">
            @foreach ($campaigns as $campaign)
                <x-campaign-card :campaign="$campaign" />
            @endforeach
        </div>

    @else

        <div class="card">
            <p class="muted">
                Belum ada campaign yang aktif.
            </p>
        </div>

    @endif

@endsection
