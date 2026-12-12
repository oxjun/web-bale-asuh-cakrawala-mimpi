<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalKegiatan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class JadwalController extends Controller
{
    public function index(Request $request): View
    {
        $bulanFilter = $request->input('bulan', now()->format('Y-m'));

        $query = JadwalKegiatan::orderBy('tanggal')->orderBy('jam_mulai');

        if ($bulanFilter !== '' && $bulanFilter !== 'semua' && preg_match('/^\d{4}-\d{2}$/', $bulanFilter)) {
            [$tahun, $bulan] = explode('-', $bulanFilter);
            $query->whereYear('tanggal', (int) $tahun)
                ->whereMonth('tanggal', (int) $bulan);
        } else {
            $bulanFilter = 'semua';
        }

        $daftarJadwal = $query->get();

        return view('admin.jadwal.index', compact('daftarJadwal', 'bulanFilter'));
    }

    public function create(): View
    {
        return view('admin.jadwal.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kegiatan' => ['required', 'string', 'max:150'],
            'jenis' => ['required', 'in:Rutin,Insidental'],
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'penanggung_jawab' => ['required', 'string', 'max:120'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ], [
            'nama_kegiatan.required' => 'Nama kegiatan wajib diisi.',
            'jenis.required' => 'Jenis kegiatan wajib dipilih.',
            'tanggal.required' => 'Tanggal kegiatan wajib diisi.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai.',
            'penanggung_jawab.required' => 'Penanggung jawab wajib diisi.',
        ]);

        JadwalKegiatan::create([
            'id_user' => Auth::id(),
            'nama_kegiatan' => $validated['nama_kegiatan'],
            'jenis' => $validated['jenis'],
            'tanggal' => $validated['tanggal'],
            'jam_mulai' => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
            'penanggung_jawab' => $validated['penanggung_jawab'],
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal kegiatan berhasil ditambahkan.');
    }

    public function edit(JadwalKegiatan $jadwal): View
    {
        return view('admin.jadwal.edit', compact('jadwal'));
    }

    public function update(Request $request, JadwalKegiatan $jadwal): RedirectResponse
    {
        $validated = $request->validate([
            'nama_kegiatan' => ['required', 'string', 'max:150'],
            'jenis' => ['required', 'in:Rutin,Insidental'],
            'tanggal' => ['required', 'date'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'penanggung_jawab' => ['required', 'string', 'max:120'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ], [
            'jam_selesai.after' => 'Jam selesai harus lebih besar dari jam mulai.',
        ]);

        $jadwal->update($validated);

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal kegiatan berhasil diperbarui.');
    }

    public function destroy(JadwalKegiatan $jadwal): RedirectResponse
    {
        $jadwal->delete();

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jadwal kegiatan berhasil dihapus.');
    }
}