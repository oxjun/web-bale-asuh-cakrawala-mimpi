<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KebutuhanHarian;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class KebutuhanController extends Controller
{
    public function index(): View
    {
        $daftarKebutuhan = KebutuhanHarian::orderByRaw("CASE WHEN status = 'Belum Terpenuhi' THEN 0 ELSE 1 END")
            ->orderByDesc('tanggal_input')
            ->get();

        return view('admin.kebutuhan.index', compact('daftarKebutuhan'));
    }

    public function create(): View
    {
        return view('admin.kebutuhan.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kebutuhan' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'in:Makanan,Kebersihan,Kesehatan,Lainnya'],
            'jumlah' => ['required', 'string', 'max:60'],
            'status' => ['required', 'in:Belum Terpenuhi,Sudah Terpenuhi'],
            'tanggal_input' => ['required', 'date'],
        ], [
            'nama_kebutuhan.required' => 'Nama kebutuhan wajib diisi.',
            'kategori.required' => 'Kategori wajib dipilih.',
            'jumlah.required' => 'Jumlah kebutuhan wajib diisi.',
            'tanggal_input.required' => 'Tanggal input wajib diisi.',
        ]);

        KebutuhanHarian::create([
            'id_user' => Auth::id(),
            'nama_kebutuhan' => $validated['nama_kebutuhan'],
            'kategori' => $validated['kategori'],
            'jumlah' => $validated['jumlah'],
            'status' => $validated['status'],
            'tanggal_input' => $validated['tanggal_input'],
        ]);

        return redirect()
            ->route('admin.kebutuhan.index')
            ->with('success', 'Kebutuhan harian berhasil ditambahkan.');
    }

    public function edit(KebutuhanHarian $kebutuhan): View
    {
        return view('admin.kebutuhan.edit', compact('kebutuhan'));
    }

    public function update(Request $request, KebutuhanHarian $kebutuhan): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kebutuhan' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'in:Makanan,Kebersihan,Kesehatan,Lainnya'],
            'jumlah' => ['required', 'string', 'max:60'],
            'status' => ['required', 'in:Belum Terpenuhi,Sudah Terpenuhi'],
            'tanggal_input' => ['required', 'date'],
        ]);

        $kebutuhan->update($validated);

        return redirect()
            ->route('admin.kebutuhan.index')
            ->with('success', 'Kebutuhan harian berhasil diperbarui.');
    }

    public function toggleStatus(KebutuhanHarian $kebutuhan): RedirectResponse
    {
        $statusBaru = $kebutuhan->status === 'Belum Terpenuhi'
            ? 'Sudah Terpenuhi'
            : 'Belum Terpenuhi';

        $kebutuhan->update(['status' => $statusBaru]);

        return redirect()
            ->route('admin.kebutuhan.index')
            ->with('success', 'Status kebutuhan diubah menjadi ' . $statusBaru . '.');
    }

    public function destroy(KebutuhanHarian $kebutuhan): RedirectResponse
    {
        $kebutuhan->delete();

        return redirect()
            ->route('admin.kebutuhan.index')
            ->with('success', 'Kebutuhan harian berhasil dihapus.');
    }
}