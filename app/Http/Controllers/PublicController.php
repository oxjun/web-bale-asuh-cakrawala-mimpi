<?php

namespace App\Http\Controllers;

use App\Models\AnakAsuh;
use App\Models\Donasi;
use App\Models\JadwalKegiatan;
use App\Models\KebutuhanHarian;
use Illuminate\View\View;

class PublicController extends Controller
{
    public function beranda(): View
    {
        $totalAnak = AnakAsuh::count();
        $anakPutra = AnakAsuh::where('jenis_kelamin', 'L')->count();
        $anakPutri = AnakAsuh::where('jenis_kelamin', 'P')->count();

        $donasiBulanIni = (int) Donasi::where('jenis_donasi', 'Uang')
            ->whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month)
            ->sum('nilai');

        $targetDonasi = (int) config('panti.target_donasi_bulanan', 15000000);
        $persentaseDonasi = $targetDonasi > 0
            ? min(100, (int) round(($donasiBulanIni / $targetDonasi) * 100))
            : 0;

        $kebutuhanDicari = KebutuhanHarian::where('status', 'Belum Terpenuhi')
            ->orderByDesc('tanggal_input')
            ->limit(6)
            ->get();

        $kegiatanMendatang = JadwalKegiatan::whereDate('tanggal', '>=', now()->toDateString())
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->limit(4)
            ->get();

        return view('public.beranda', compact(
            'totalAnak',
            'anakPutra',
            'anakPutri',
            'donasiBulanIni',
            'targetDonasi',
            'persentaseDonasi',
            'kebutuhanDicari',
            'kegiatanMendatang'
        ));
    }

    public function tentangKami(): View
    {
        return view('public.tentang');
    }

    public function kegiatan(): View
    {
        $hariIni = now()->toDateString();

        $kegiatanMendatang = JadwalKegiatan::whereDate('tanggal', '>=', $hariIni)
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        $kegiatanTerakhir = JadwalKegiatan::whereDate('tanggal', '<', $hariIni)
            ->orderByDesc('tanggal')
            ->orderByDesc('jam_mulai')
            ->limit(10)
            ->get();

        return view('public.kegiatan', compact('kegiatanMendatang', 'kegiatanTerakhir'));
    }
}