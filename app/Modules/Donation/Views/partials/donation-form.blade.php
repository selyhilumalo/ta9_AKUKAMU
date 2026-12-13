<h2>Form donasi</h2>

<form action="{{ route('donations.store', $campaign) }}" method="POST">
    @csrf

    <label for="donor_name">Nama</label>
    <input id="donor_name" name="donor_name" value="{{ old('donor_name', auth()->user()->name ?? '') }}">
    @error('donor_name') <div class="error">{{ $message }}</div> @enderror

    <label for="donor_email">Email</label>
    <input id="donor_email" type="email" name="donor_email" value="{{ old('donor_email', auth()->user()->email ?? '') }}">
    @error('donor_email') <div class="error">{{ $message }}</div> @enderror

    <label for="amount">Nominal (Rp)</label>
    <input id="amount" type="number" name="amount" min="10000" step="1000" value="{{ old('amount') }}">
    @error('amount') <div class="error">{{ $message }}</div> @enderror

    <label for="message">Pesan (opsional)</label>
    <textarea id="message" name="message" rows="3">{{ old('message') }}</textarea>
    @error('message') <div class="error">{{ $message }}</div> @enderror

    <p><button type="submit" class="btn">Kirim donasi</button></p>
</form>
