<?php

namespace Database\Seeders;

use App\Models\AnakAsuh;
use App\Models\Donasi;
use App\Models\JadwalKegiatan;
use App\Models\KebutuhanHarian;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'nama' => 'Pengelola Utama Bale Asuh',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        $daftarAnak = [
            ['nama_anak' => 'Raka Pratama Wijaya', 'tanggal_lahir' => '2014-05-14', 'jenis_kelamin' => 'L', 'tanggal_masuk' => '2021-07-10'],
            ['nama_anak' => 'Nadia Putri Ramadhani', 'tanggal_lahir' => '2016-08-22', 'jenis_kelamin' => 'P', 'tanggal_masuk' => '2022-01-15'],
            ['nama_anak' => 'Fajar Maulana Hakim', 'tanggal_lahir' => '2012-11-03', 'jenis_kelamin' => 'L', 'tanggal_masuk' => '2020-03-19'],
            ['nama_anak' => 'Salsabila Zahra', 'tanggal_lahir' => '2018-02-11', 'jenis_kelamin' => 'P', 'tanggal_masuk' => '2023-06-01'],
            ['nama_anak' => 'Dimas Saputra', 'tanggal_lahir' => '2015-09-27', 'jenis_kelamin' => 'L', 'tanggal_masuk' => '2022-09-12'],
            ['nama_anak' => 'Aisyah Nurul Hidayah', 'tanggal_lahir' => '2013-04-09', 'jenis_kelamin' => 'P', 'tanggal_masuk' => '2021-02-24'],
        ];

        $anakModels = [];
        foreach ($daftarAnak as $anak) {
            $anakModels[] = AnakAsuh::create($anak);
        }

        $daftarKebutuhan = [
            ['id_user' => $admin->id_user, 'nama_kebutuhan' => 'Beras Medium Pulen', 'kategori' => 'Makanan', 'jumlah' => '50 kg', 'status' => 'Belum Terpenuhi', 'tanggal_input' => now()->subDays(2)->toDateString()],
            ['id_user' => $admin->id_user, 'nama_kebutuhan' => 'Minyak Goreng & Telur Ayam', 'kategori' => 'Makanan', 'jumlah' => '15 liter & 10 peti', 'status' => 'Belum Terpenuhi', 'tanggal_input' => now()->subDays(1)->toDateString()],
            ['id_user' => $admin->id_user, 'nama_kebutuhan' => 'Sabun Mandi, Sampo & Pasta Gigi', 'kategori' => 'Kebersihan', 'jumlah' => '24 paket', 'status' => 'Belum Terpenuhi', 'tanggal_input' => now()->toDateString()],
            ['id_user' => $admin->id_user, 'nama_kebutuhan' => 'Multivitamin Anak & Kotak P3K', 'kategori' => 'Kesehatan', 'jumlah' => '12 botol', 'status' => 'Belum Terpenuhi', 'tanggal_input' => now()->toDateString()],
            ['id_user' => $admin->id_user, 'nama_kebutuhan' => 'Buku Tulis & Alat Tulis Sekolah', 'kategori' => 'Lainnya', 'jumlah' => '30 paket', 'status' => 'Sudah Terpenuhi', 'tanggal_input' => now()->subDays(6)->toDateString()],
            ['id_user' => $admin->id_user, 'nama_kebutuhan' => 'Susu UHT Kotak Anak', 'kategori' => 'Makanan', 'jumlah' => '8 dus', 'status' => 'Sudah Terpenuhi', 'tanggal_input' => now()->subDays(9)->toDateString()],
        ];

        foreach ($daftarKebutuhan as $kebutuhan) {
            KebutuhanHarian::create($kebutuhan);
        }

        $daftarJadwal = [
            ['id_user' => $admin->id_user, 'nama_kegiatan' => 'Bimbingan Belajar Matematika & Bahasa Inggris', 'jenis' => 'Rutin', 'tanggal' => now()->addDays(1)->toDateString(), 'jam_mulai' => '15:30', 'jam_selesai' => '17:30', 'penanggung_jawab' => 'Ibu Ratna Sari, S.Pd.', 'keterangan' => 'Pendampingan tugas sekolah tingkat SD dan SMP.'],
            ['id_user' => $admin->id_user, 'nama_kegiatan' => 'Pemeriksaan Kesehatan dan Gigi Berkala', 'jenis' => 'Insidental', 'tanggal' => now()->addDays(3)->toDateString(), 'jam_mulai' => '09:00', 'jam_selesai' => '12:00', 'penanggung_jawab' => 'dr. Hendra Kusuma', 'keterangan' => 'Pemeriksaan kesehatan umum bersama relawan medis.'],
            ['id_user' => $admin->id_user, 'nama_kegiatan' => 'Kerja Bakti Asrama dan Kebun Sayur Panti', 'jenis' => 'Rutin', 'tanggal' => now()->addDays(5)->toDateString(), 'jam_mulai' => '07:30', 'jam_selesai' => '09:30', 'penanggung_jawab' => 'Bapak Slamet Riyadi', 'keterangan' => 'Melatih kemandirian anak merawat lingkungan panti.'],
            ['id_user' => $admin->id_user, 'nama_kegiatan' => 'Lokakarya Melukis dan Prakarya Kreatif', 'jenis' => 'Insidental', 'tanggal' => now()->addDays(10)->toDateString(), 'jam_mulai' => '10:00', 'jam_selesai' => '12:30', 'penanggung_jawab' => 'Komunitas Seni Cakrawala', 'keterangan' => 'Pengembangan kreativitas seni rupa untuk anak asuh.'],
            ['id_user' => $admin->id_user, 'nama_kegiatan' => 'Doa Bersama dan Santunan Akhir Pekan', 'jenis' => 'Rutin', 'tanggal' => now()->subDays(4)->toDateString(), 'jam_mulai' => '16:00', 'jam_selesai' => '17:30', 'penanggung_jawab' => 'Ustaz Ahmad Fauzi', 'keterangan' => 'Pembinaan karakter dan doa bersama para donatur.'],
            ['id_user' => $admin->id_user, 'nama_kegiatan' => 'Pelatihan Komputer Dasar untuk Anak SMP', 'jenis' => 'Rutin', 'tanggal' => now()->subDays(11)->toDateString(), 'jam_mulai' => '14:00', 'jam_selesai' => '16:00', 'penanggung_jawab' => 'Kak Bagas Pradipta', 'keterangan' => 'Pengenalan aplikasi perkantoran dan literasi digital.'],
        ];

        foreach ($daftarJadwal as $jadwal) {
            JadwalKegiatan::create($jadwal);
        }

        $contohDonasi = [
            ['id_user' => $admin->id_user, 'id_anak' => null, 'nama_donatur' => 'Keluarga Besar Bapak H. Suryanto', 'jenis_donasi' => 'Uang', 'nilai' => 4500000, 'keterangan_barang' => 'Donasi tunai bulanan', 'tanggal' => now()->startOfMonth()->addDays(1)->toDateString(), 'sumber' => 'Offline'],
            ['id_user' => null, 'id_anak' => $anakModels[0]->id_anak, 'nama_donatur' => 'Dian Kartika Putri', 'jenis_donasi' => 'Uang', 'nilai' => 2750000, 'keterangan_barang' => 'Bantuan biaya sekolah Raka', 'tanggal' => now()->startOfMonth()->addDays(2)->toDateString(), 'sumber' => 'Online'],
            ['id_user' => $admin->id_user, 'id_anak' => null, 'nama_donatur' => 'Majelis Taklim Al-Ikhlas', 'jenis_donasi' => 'Barang', 'nilai' => 0, 'keterangan_barang' => '3 karung beras 25 kg dan 5 dus mie instan', 'tanggal' => now()->toDateString(), 'sumber' => 'Offline'],
            ['id_user' => $admin->id_user, 'id_anak' => null, 'nama_donatur' => 'CV Sinar Harapan Mandiri', 'jenis_donasi' => 'Uang', 'nilai' => 6000000, 'keterangan_barang' => 'Sumbangan CSR perusahaan', 'tanggal' => now()->subMonths(1)->startOfMonth()->addDays(10)->toDateString(), 'sumber' => 'Offline'],
            ['id_user' => null, 'id_anak' => null, 'nama_donatur' => 'Rizky Ramadhan', 'jenis_donasi' => 'Uang', 'nilai' => 3500000, 'keterangan_barang' => 'Donasi daring bulanan', 'tanggal' => now()->subMonths(1)->startOfMonth()->addDays(15)->toDateString(), 'sumber' => 'Online'],
            ['id_user' => $admin->id_user, 'id_anak' => null, 'nama_donatur' => 'Ibu Sri Wahyuni', 'jenis_donasi' => 'Uang', 'nilai' => 5200000, 'keterangan_barang' => 'Donasi langsung di sekretariat', 'tanggal' => now()->subMonths(2)->startOfMonth()->addDays(8)->toDateString(), 'sumber' => 'Offline'],
            ['id_user' => null, 'id_anak' => $anakModels[1]->id_anak, 'nama_donatur' => 'Arif Setiawan', 'jenis_donasi' => 'Uang', 'nilai' => 4100000, 'keterangan_barang' => 'Perlengkapan sekolah', 'tanggal' => now()->subMonths(3)->startOfMonth()->addDays(12)->toDateString(), 'sumber' => 'Online'],
            ['id_user' => $admin->id_user, 'id_anak' => null, 'nama_donatur' => 'Paguyuban Warga RW 04', 'jenis_donasi' => 'Uang', 'nilai' => 4800000, 'keterangan_barang' => 'Santunan rutin warga', 'tanggal' => now()->subMonths(4)->startOfMonth()->addDays(7)->toDateString(), 'sumber' => 'Offline'],
            ['id_user' => null, 'id_anak' => null, 'nama_donatur' => 'Novianti Kusuma', 'jenis_donasi' => 'Uang', 'nilai' => 3900000, 'keterangan_barang' => 'Donasi daring', 'tanggal' => now()->subMonths(5)->startOfMonth()->addDays(18)->toDateString(), 'sumber' => 'Online'],
        ];

        foreach ($contohDonasi as $donasi) {
            Donasi::create($donasi);
        }
    }
}