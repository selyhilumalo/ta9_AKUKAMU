<h2>Donatur terbaru</h2>

@forelse ($donors as $donor)
    <p>
        <strong>{{ $donor->donor_name }}</strong>
        memberi Rp {{ number_format($donor->amount, 0, ',', '.') }}
        @if ($donor->message)
            <br><span class="muted">"{{ $donor->message }}"</span>
        @endif
    </p>
@empty
    <p class="muted">Belum ada donasi terverifikasi. Jadilah yang pertama.</p>
@endforelse
