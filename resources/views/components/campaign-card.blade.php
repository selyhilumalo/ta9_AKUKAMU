
@props(['campaign'])

@php
    $collected = $campaign->dana_terkumpul ?? 0;
    $target = $campaign->target_dana ?? 0;

    $progress = $target > 0
        ? min(100, round(($collected / $target) * 100))
        : 0;

    $detailUrl = route('campaigns.show', $campaign->slug);
@endphp

<article class="campaign-card">
    <a href="{{ $detailUrl }}" class="campaign-image">
        @if ($campaign->image)
            <img
                src="{{ asset('storage/' . $campaign->image) }}"
                alt="{{ $campaign->judul }}"
            >
        @else
            <div class="campaign-placeholder">
                <span>💜</span>
                <p>Aku & Kamu</p>
            </div>
        @endif
    </a>

    <div class="campaign-content">
        <div>
            <span class="campaign-category">
                {{ $campaign->kategori?->label ?? 'Donasi' }}
            </span>

            <h2>
                <a href="{{ $detailUrl }}">
                    {{ $campaign->judul }}
                </a>
            </h2>

            <p class="campaign-description">
                {{ \Illuminate\Support\Str::limit(strip_tags($campaign->deskripsi), 100) }}
            </p>
        </div>

        <div class="campaign-donation">
            <div class="campaign-progress">
                <div style="width: {{ $progress }}%"></div>
            </div>

            <div class="campaign-amount">
                <div>
                    <span>Terkumpul</span>
                    <strong>
                        Rp {{ number_format($collected, 0, ',', '.') }}
                    </strong>
                </div>

                <div class="target-amount">
                    <span>Target</span>
                    <strong>
                        Rp {{ number_format($target, 0, ',', '.') }}
                    </strong>
                </div>
            </div>

            <div class="campaign-footer">
                <span>{{ $progress }}% tercapai</span>

                <a href="{{ $detailUrl }}">
                    Lihat detail →
                </a>
            </div>
        </div>
    </div>
</article>
