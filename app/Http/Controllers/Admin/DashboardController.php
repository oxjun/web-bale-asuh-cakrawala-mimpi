<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnakAsuh;
use App\Models\Donasi;
use App\Models\JadwalKegiatan;
use App\Models\KebutuhanHarian;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalDonasiBulanIni = (int) Donasi::where('jenis_donasi', 'Uang')
            ->whereYear('tanggal', now()->year)
            ->whereMonth('tanggal', now()->month)
            ->sum('nilai');

        $totalAnakAsuh = AnakAsuh::count();

        $kebutuhanBelumTerpenuhi = KebutuhanHarian::where('status', 'Belum Terpenuhi')
            ->orderByDesc('tanggal_input')
            ->get();

        $kegiatan7Hari = JadwalKegiatan::whereBetween('tanggal', [
            now()->toDateString(),
            now()->addDays(7)->toDateString(),
        ])
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        $chartLabels = [];
        $chartOffline = [];
        $chartOnline = [];

        for ($i = 5; $i >= 0; $i--) {
            $bulan = now()->subMonths($i);
            $chartLabels[] = $bulan->translatedFormat('M Y');

            $chartOffline[] = (int) Donasi::where('jenis_donasi', 'Uang')
                ->where('sumber', 'Offline')
                ->whereYear('tanggal', $bulan->year)
                ->whereMonth('tanggal', $bulan->month)
                ->sum('nilai');

            $chartOnline[] = (int) Donasi::where('jenis_donasi', 'Uang')
                ->where('sumber', 'Online')
                ->whereYear('tanggal', $bulan->year)
                ->whereMonth('tanggal', $bulan->month)
                ->sum('nilai');
        }

        return view('admin.dashboard', compact(
            'totalDonasiBulanIni',
            'totalAnakAsuh',
            'kebutuhanBelumTerpenuhi',
            'kegiatan7Hari',
            'chartLabels',
            'chartOffline',
            'chartOnline'
        ));
    }
}