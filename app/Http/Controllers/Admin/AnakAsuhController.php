<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AnakAsuh;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnakAsuhController extends Controller
{
    public function index(): View
    {
        $anakAsuh = AnakAsuh::orderBy('nama_anak')->get();

        return view('admin.anak-asuh.index', compact('anakAsuh'));
    }

    public function create(): View
    {
        return view('admin.anak-asuh.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_anak' => ['required', 'string', 'max:120'],
            'tanggal_lahir' => ['nullable', 'date', 'before_or_equal:today'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tanggal_masuk' => ['required', 'date'],
        ], [
            'nama_anak.required' => 'Nama anak asuh wajib diisi.',
            'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'tanggal_masuk.required' => 'Tanggal masuk wajib diisi.',
        ]);

        AnakAsuh::create($validated);

        return redirect()
            ->route('admin.anak-asuh.index')
            ->with('success', 'Data anak asuh berhasil ditambahkan.');
    }

    public function edit(AnakAsuh $anakAsuh): View
    {
        return view('admin.anak-asuh.edit', compact('anakAsuh'));
    }

    public function update(Request $request, AnakAsuh $anakAsuh): RedirectResponse
    {
        $validated = $request->validate([
            'nama_anak' => ['required', 'string', 'max:120'],
            'tanggal_lahir' => ['nullable', 'date', 'before_or_equal:today'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tanggal_masuk' => ['required', 'date'],
        ]);

        $anakAsuh->update($validated);

        return redirect()
            ->route('admin.anak-asuh.index')
            ->with('success', 'Data anak asuh berhasil diperbarui.');
    }

    public function destroy(AnakAsuh $anakAsuh): RedirectResponse
    {
        $anakAsuh->delete();

        return redirect()
            ->route('admin.anak-asuh.index')
            ->with('success', 'Data anak asuh berhasil dihapus.');
    }
}