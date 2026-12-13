<?php

namespace Database\Seeders;

use App\Models\User;
use App\Modules\Campaign\Models\Campaign;
use App\Modules\Donation\Models\Donation;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedUsers();
        $this->seedCampaigns();
        $this->seedDonations();
    }

    private function seedUsers(): void
    {
        $akun = [
            ['Admin Aku Kamu', 'admin@akukamu.test', 'admin12345', 'admin'],
            ['Petugas Donasi', 'petugas@akukamu.test', 'petugas12345', 'petugas'],
            ['Donatur Contoh', 'donatur@akukamu.test', 'donatur12345', 'donatur'],
        ];

        foreach ($akun as [$nama, $email, $password, $role]) {
            User::updateOrCreate(
                ['email' => $email],
                ['name' => $nama, 'password' => Hash::make($password), 'role' => $role]
            );
        }
    }

    private function seedCampaigns(): void
    {
        $kategoriIds = $this->kategoriIds();

        $data = [
            ['Bantuan Paket Sekolah Anak Yatim', 'Penggalangan dana untuk tas, buku, alat tulis, dan seragam bagi anak yatim yang membutuhkan.', 75000000, 8500000, '2026-11-01', '2027-02-28'],
            ['Kebutuhan Harian Lansia Terlantar', 'Bantuan sembako, perlengkapan kebersihan, dan pemeriksaan kesehatan dasar untuk lansia terlantar.', 60000000, 4200000, '2026-11-01', '2027-03-31'],
            ['Pencegahan Eksploitasi Anak', 'Program edukasi dan pendampingan untuk mencegah eksploitasi anak di wilayah rawan sosial.', 90000000, 12000000, '2026-11-01', '2027-04-30'],
            ['Kelas Literasi Digital Keluarga', 'Kelas edukasi digital bagi orang tua dan anak agar lebih bijak menggunakan internet.', 45000000, 3500000, '2026-11-01', '2027-01-31'],
            ['Pemeriksaan Kesehatan Gratis Warga', 'Pemeriksaan kesehatan dasar dan penyuluhan gizi gratis untuk warga prasejahtera.', 50000000, 2000000, '2026-11-01', '2027-05-31'],
            ['Beasiswa Anak Pekerja Harian', 'Dukungan biaya pendidikan bagi anak dari keluarga pekerja harian agar tetap bersekolah.', 80000000, 6000000, '2026-11-01', '2027-06-30'],
        ];

        foreach ($data as $i => [$judul, $deskripsi, $target, $terkumpul, $mulai, $selesai]) {
            $campaign = Campaign::firstOrNew(['judul' => $judul]);

            if (! $campaign->exists) {
                $campaign->dana_terkumpul = $terkumpul;
            }

            $campaign->fill([
                'kategori_id'     => $kategoriIds[$i % count($kategoriIds)],
                'deskripsi'       => $deskripsi,
                'target_dana'     => $target,
                'tanggal_mulai'   => $mulai,
                'tanggal_selesai' => $selesai,
                'status'          => 'aktif',
            ]);

            if (blank($campaign->slug)) {
                $campaign->slug = Str::slug($judul);
            }

            $campaign->save();
        }
    }

    private function seedDonations(): void
    {
        if (Donation::count() >= 6) {
            return;
        }

        $campaigns = Campaign::orderBy('id')->get();

        if ($campaigns->isEmpty()) {
            return;
        }

        $data = [
            ['Rani Putri', 'rani@example.com', 250000, 'berhasil', 'Semoga bermanfaat.'],
            ['Budi Santoso', 'budi@example.com', 500000, 'berhasil', null],
            ['Siti Aminah', 'siti@example.com', 100000, 'menunggu', 'Menunggu verifikasi.'],
            ['Dewi Lestari', 'dewi@example.com', 750000, 'berhasil', 'Untuk adik-adik.'],
            ['Andi Wijaya', 'andi@example.com', 150000, 'menunggu', null],
            ['Maya Sari', 'maya@example.com', 300000, 'ditolak', 'Bukti tidak jelas.'],
            ['Rizky Pratama', 'rizky@example.com', 1000000, 'berhasil', 'Semangat!'],
        ];

        foreach ($data as $i => [$nama, $email, $nominal, $status, $pesan]) {
            $campaign = $campaigns[$i % $campaigns->count()];

            $donation = Donation::create([
                'campaign_id' => $campaign->id,
                'donor_name'  => $nama,
                'donor_email' => $email,
                'amount'      => $nominal,
                'message'     => $pesan,
                'status'      => $status,
            ]);

            Donation::applyToCampaign($donation->status, $nominal, $campaign->id, 1);
        }
    }

    // Pakai kategori yang sudah ada, atau buat satu jika tabel kategoris masih kosong
    private function kategoriIds(): array
    {
        $ids = DB::table('kategoris')->orderBy('id')->pluck('id')->all();

        if (! empty($ids)) {
            return $ids;
        }

        $cols = Schema::getColumnListing('kategoris');
        $row = [];

        foreach (['nama', 'name', 'nama_kategori', 'judul'] as $kolom) {
            if (in_array($kolom, $cols, true)) {
                $row[$kolom] = 'Sosial';
                break;
            }
        }
        if (in_array('slug', $cols, true)) {
            $row['slug'] = 'sosial';
        }
        if (in_array('created_at', $cols, true)) {
            $row['created_at'] = now();
            $row['updated_at'] = now();
        }

        return [(int) DB::table('kategoris')->insertGetId($row)];
    }
}
