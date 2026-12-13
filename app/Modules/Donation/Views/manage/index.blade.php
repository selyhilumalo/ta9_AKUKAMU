@extends('layouts.app')

@section('title', 'Kelola donasi')

@section('content')
    <div class="head">
        <h1>Kelola donasi</h1>
        <button type="button" id="btn-add" class="btn">Tambah donasi</button>
    </div>

    <p class="muted">Halaman ini memakai AJAX: tambah, ubah, dan hapus tanpa memuat ulang halaman.
        @unless (auth()->user()->isAdmin())
            Role Anda (petugas) tidak dapat menghapus data.
        @endunless
    </p>

    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>No</th><th>Donatur</th><th>Campaign</th><th>Nominal</th><th>Status</th><th>Bukti</th><th>Tanggal</th><th>Aksi</th></tr>
            </thead>
            <tbody id="rows">
                <tr><td colspan="8" class="muted">Memuat data...</td></tr>
            </tbody>
        </table>
    </div>

    <dialog id="modal">
        <h2 id="modal-title" style="margin-top:0;">Tambah donasi</h2>

        <form id="donation-form" enctype="multipart/form-data" novalidate>
            <label for="campaign_id">Campaign</label>
            <select id="campaign_id" name="campaign_id">
                <option value="">Pilih campaign</option>
                @foreach ($campaigns as $campaign)
                    <option value="{{ $campaign->id }}">{{ $campaign->judul }}</option>
                @endforeach
            </select>
            <div class="error" data-error="campaign_id"></div>

            <label for="donor_name">Nama donatur</label>
            <input id="donor_name" name="donor_name">
            <div class="error" data-error="donor_name"></div>

            <label for="donor_email">Email donatur</label>
            <input id="donor_email" type="email" name="donor_email">
            <div class="error" data-error="donor_email"></div>

            <label for="amount">Nominal (Rp)</label>
            <input id="amount" type="number" name="amount" min="10000" step="1000">
            <div class="error" data-error="amount"></div>

            <label for="status">Status</label>
            <select id="status" name="status">
                @foreach ($statuses as $value => $label)
                    <option value="{{ $value }}">{{ $label }}</option>
                @endforeach
            </select>
            <div class="error" data-error="status"></div>

            <label for="message">Pesan (opsional)</label>
            <textarea id="message" name="message" rows="2"></textarea>
            <div class="error" data-error="message"></div>

            <label for="bukti">Bukti pembayaran (jpg, png, webp, pdf, maks 2 MB)</label>
            <div id="bukti-now" class="muted"></div>
            <input id="bukti" type="file" name="bukti" accept="image/png,image/jpeg,image/webp,application/pdf">
            <div class="error" data-error="bukti"></div>

            <p class="actions" style="margin-top:1.2rem;">
                <button type="submit" id="btn-save" class="btn">Simpan</button>
                <button type="button" id="btn-cancel" class="btn btn-light">Batal</button>
            </p>
        </form>
    </dialog>

    <div id="toast" class="toast" hidden></div>
@endsection

@push('scripts')
<script>
(function () {
    const URLS = {
        list: @json(route('manage.donations.list')),
        store: @json(route('manage.donations.store')),
        base: @json(url('manage/donations')),
    };
    const IS_ADMIN = @json(auth()->user()->isAdmin());
    const csrf = document.querySelector('meta[name="csrf-token"]').content;
    const headers = { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' };
    const BADGE = { berhasil: 'badge-success', menunggu: 'badge-warning', ditolak: 'badge-danger' };

    const rowsEl = document.getElementById('rows');
    const modal = document.getElementById('modal');
    const form = document.getElementById('donation-form');
    const modalTitle = document.getElementById('modal-title');
    const saveBtn = document.getElementById('btn-save');
    const buktiNow = document.getElementById('bukti-now');
    const toast = document.getElementById('toast');
    let editingId = null;
    let toastTimer = null;

    const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
    const rupiah = (n) => Number(n).toLocaleString('id-ID');

    function notify(message, isError = false) {
        toast.textContent = message;
        toast.className = 'toast' + (isError ? ' err' : '');
        toast.hidden = false;
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => { toast.hidden = true; }, 3500);
    }

    function clearErrors() {
        form.querySelectorAll('[data-error]').forEach((el) => { el.textContent = ''; });
    }

    function showErrors(errors) {
        Object.keys(errors).forEach((field) => {
            const el = form.querySelector('[data-error="' + field + '"]');
            if (el) { el.textContent = errors[field][0]; }
        });
    }

    function render(list) {
        if (!list.length) {
            rowsEl.innerHTML = '<tr><td colspan="8" class="muted">Belum ada donasi.</td></tr>';
            return;
        }

        rowsEl.innerHTML = list.map((d, i) => `
            <tr>
                <td>${i + 1}</td>
                <td>${esc(d.donor_name)}<br><span class="muted">${esc(d.donor_email)}</span></td>
                <td>${esc(d.campaign)}</td>
                <td>Rp ${rupiah(d.amount)}</td>
                <td><span class="badge ${BADGE[d.status] || 'badge-warning'}">${esc(d.status)}</span></td>
                <td>${d.bukti_url ? '<a href="' + esc(d.bukti_url) + '" target="_blank" rel="noopener">Buka bukti</a>' : '<span class="muted">-</span>'}</td>
                <td>${esc(d.created_at)}</td>
                <td>
                    <div class="actions">
                        <button type="button" class="btn btn-sm" data-edit="${d.id}">Edit</button>
                        ${IS_ADMIN ? '<button type="button" class="btn btn-danger btn-sm" data-delete="' + d.id + '">Hapus</button>' : ''}
                    </div>
                </td>
            </tr>`).join('');
    }

    async function load() {
        try {
            const res = await fetch(URLS.list, { headers });
            const json = await res.json();
            render(json.data || []);
        } catch (e) {
            rowsEl.innerHTML = '<tr><td colspan="8" class="error">Gagal memuat data.</td></tr>';
        }
    }

    function openCreate() {
        editingId = null;
        form.reset();
        clearErrors();
        buktiNow.innerHTML = '';
        modalTitle.textContent = 'Tambah donasi';
        modal.showModal();
    }

    async function openEdit(id) {
        const res = await fetch(URLS.base + '/' + id, { headers });
        if (!res.ok) { notify('Data tidak ditemukan.', true); return; }
        const d = (await res.json()).data;

        editingId = id;
        form.reset();
        clearErrors();
        form.elements['campaign_id'].value = d.campaign_id;
        form.elements['donor_name'].value = d.donor_name || '';
        form.elements['donor_email'].value = d.donor_email || '';
        form.elements['amount'].value = d.amount;
        form.elements['status'].value = d.status;
        form.elements['message'].value = d.message || '';
        buktiNow.innerHTML = d.bukti_url
            ? 'Bukti saat ini: <a href="' + esc(d.bukti_url) + '" target="_blank" rel="noopener">buka file</a>. Pilih file baru untuk menggantinya.'
            : 'Belum ada bukti.';
        modalTitle.textContent = 'Edit donasi';
        modal.showModal();
    }

    async function remove(id) {
        if (!confirm('Hapus donasi ini beserta file buktinya?')) { return; }
        const res = await fetch(URLS.base + '/' + id, { method: 'DELETE', headers });
        const json = await res.json().catch(() => ({}));
        if (!res.ok) { notify(json.message || 'Gagal menghapus.', true); return; }
        notify(json.message);
        load();
    }

    form.addEventListener('submit', async (e) => {
        e.preventDefault();
        clearErrors();
        saveBtn.disabled = true;

        const fd = new FormData(form);
        let url = URLS.store;
        if (editingId) {
            url = URLS.base + '/' + editingId;
            fd.append('_method', 'PUT');
        }

        try {
            const res = await fetch(url, { method: 'POST', headers, body: fd });
            const json = await res.json().catch(() => ({}));

            if (res.status === 422) { showErrors(json.errors || {}); return; }
            if (!res.ok) { notify(json.message || 'Terjadi kesalahan.', true); return; }

            modal.close();
            notify(json.message);
            load();
        } catch (err) {
            notify('Koneksi bermasalah. Coba lagi.', true);
        } finally {
            saveBtn.disabled = false;
        }
    });

    rowsEl.addEventListener('click', (e) => {
        const editBtn = e.target.closest('[data-edit]');
        const delBtn = e.target.closest('[data-delete]');
        if (editBtn) { openEdit(editBtn.dataset.edit); }
        if (delBtn) { remove(delBtn.dataset.delete); }
    });

    document.getElementById('btn-add').addEventListener('click', openCreate);
    document.getElementById('btn-cancel').addEventListener('click', () => modal.close());

    load();
})();
</script>
@endpush
