<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnakAsuh;
use App\Models\Donasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DonasiAdminController extends Controller
{
    public function index(Request $request): View
    {
        $bulanFilter = $request->input('bulan', now()->format('Y-m'));

        $query = Donasi::with('anakAsuh')->orderByDesc('tanggal')->orderByDesc('id_donasi');

        if ($bulanFilter !== '' && $bulanFilter !== 'semua' && preg_match('/^\d{4}-\d{2}$/', $bulanFilter)) {
            [$tahun, $bulan] = explode('-', $bulanFilter);
            $query->whereYear('tanggal', (int) $tahun)
                ->whereMonth('tanggal', (int) $bulan);
        } else {
            $bulanFilter = 'semua';
        }

        $daftarDonasi = $query->get();

        $totalRekapUang = (int) $daftarDonasi
            ->where('jenis_donasi', 'Uang')
            ->sum('nilai');

        return view('admin.donasi.index', compact('daftarDonasi', 'bulanFilter', 'totalRekapUang'));
    }

    public function create(): View
    {
        $daftarAnak = AnakAsuh::orderBy('nama_anak')->get();

        return view('admin.donasi.create', compact('daftarAnak'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_donatur' => ['required', 'string', 'max:120'],
            'id_anak' => ['nullable', 'exists:anak_asuh,id_anak'],
            'jenis_donasi' => ['required', 'in:Uang,Barang'],
            'nilai' => ['nullable', 'required_if:jenis_donasi,Uang', 'integer', 'min:0'],
            'keterangan_barang' => ['nullable', 'required_if:jenis_donasi,Barang', 'string', 'max:500'],
            'tanggal' => ['required', 'date'],
        ], [
            'nama_donatur.required' => 'Nama donatur wajib diisi.',
            'nilai.required_if' => 'Nominal uang wajib diisi untuk donasi uang.',
            'keterangan_barang.required_if' => 'Keterangan barang wajib diisi untuk donasi barang.',
            'tanggal.required' => 'Tanggal donasi wajib diisi.',
        ]);

        Donasi::create([
            'id_user' => Auth::id(),
            'id_anak' => $validated['id_anak'] ?? null,
            'id_transaksi' => null,
            'nama_donatur' => $validated['nama_donatur'],
            'jenis_donasi' => $validated['jenis_donasi'],
            'nilai' => $validated['jenis_donasi'] === 'Uang' ? (int) ($validated['nilai'] ?? 0) : 0,
            'keterangan_barang' => $validated['keterangan_barang'] ?? null,
            'tanggal' => $validated['tanggal'],
            'sumber' => 'Offline',
        ]);

        return redirect()
            ->route('admin.donasi.index')
            ->with('success', 'Donasi offline berhasil ditambahkan.');
    }

    public function edit(Donasi $donasi): View
    {
        if ($donasi->sumber !== 'Offline') {
            abort(403, 'Donasi online tidak dapat diubah dari admin.');
        }

        $daftarAnak = AnakAsuh::orderBy('nama_anak')->get();

        return view('admin.donasi.edit', compact('donasi', 'daftarAnak'));
    }

    public function update(Request $request, Donasi $donasi): RedirectResponse
    {
        if ($donasi->sumber !== 'Offline') {
            abort(403, 'Donasi online tidak dapat diubah dari admin.');
        }

        $validated = $request->validate([
            'nama_donatur' => ['required', 'string', 'max:120'],
            'id_anak' => ['nullable', 'exists:anak_asuh,id_anak'],
            'jenis_donasi' => ['required', 'in:Uang,Barang'],
            'nilai' => ['nullable', 'required_if:jenis_donasi,Uang', 'integer', 'min:0'],
            'keterangan_barang' => ['nullable', 'required_if:jenis_donasi,Barang', 'string', 'max:500'],
            'tanggal' => ['required', 'date'],
        ]);

        $donasi->update([
            'id_anak' => $validated['id_anak'] ?? null,
            'nama_donatur' => $validated['nama_donatur'],
            'jenis_donasi' => $validated['jenis_donasi'],
            'nilai' => $validated['jenis_donasi'] === 'Uang' ? (int) ($validated['nilai'] ?? 0) : 0,
            'keterangan_barang' => $validated['keterangan_barang'] ?? null,
            'tanggal' => $validated['tanggal'],
        ]);

        return redirect()
            ->route('admin.donasi.index')
            ->with('success', 'Donasi offline berhasil diperbarui.');
    }

    public function destroy(Donasi $donasi): RedirectResponse
    {
        if ($donasi->sumber !== 'Offline') {
            abort(403, 'Donasi online tidak dapat dihapus dari admin.');
        }

        $donasi->delete();

        return redirect()
            ->route('admin.donasi.index')
            ->with('success', 'Donasi offline berhasil dihapus.');
    }
}