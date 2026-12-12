<?php

namespace App\Http\Controllers;

use App\Models\AnakAsuh;
use App\Models\Transaksi;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DonasiController extends Controller
{
    public function form(Request $request): View
    {
        $daftarAnak = AnakAsuh::orderBy('nama_anak')->get();
        $nominalCepat = [50000, 100000, 250000, 500000, 1000000];

        $selectedAnakId = $request->query('id_anak');
        $nominalQuery = (int) $request->query('nominal', 0);
        $selectedNominal = $nominalQuery >= 10000 ? $nominalQuery : 100000;

        return view('public.donasi.form', compact(
            'daftarAnak',
            'nominalCepat',
            'selectedAnakId',
            'selectedNominal'
        ));
    }

    public function store(Request $request, MidtransService $midtrans): RedirectResponse
    {
        $validated = $request->validate([
            'nominal_pilihan' => ['nullable', 'integer', 'min:0'],
            'nominal_custom' => ['nullable', 'integer', 'min:10000', 'max:1000000000'],
            'peruntukan' => ['required', 'in:umum,anak'],
            'id_anak' => ['nullable', 'required_if:peruntukan,anak', 'exists:anak_asuh,id_anak'],
            'nama_donatur' => ['required', 'string', 'max:120'],
            'email' => ['nullable', 'email', 'max:120'],
            'keterangan' => ['nullable', 'string', 'max:500'],
            'persetujuan' => ['accepted'],
        ], [
            'nominal_custom.min' => 'Nominal donasi minimal Rp 10.000.',
            'id_anak.required_if' => 'Silakan pilih anak asuh untuk peruntukan khusus.',
            'nama_donatur.required' => 'Nama donatur wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'persetujuan.accepted' => 'Anda wajib menyetujui pernyataan persetujuan data.',
        ]);

        $jumlah = ! empty($validated['nominal_custom'])
            ? (int) $validated['nominal_custom']
            : (int) ($validated['nominal_pilihan'] ?? 0);

        if ($jumlah < 10000) {
            return back()
                ->withInput()
                ->withErrors(['nominal_custom' => 'Pilih nominal cepat atau isi nominal minimal Rp 10.000.']);
        }

        $orderId = 'BACM-' . now()->format('YmdHis') . '-' . strtoupper(Str::random(4));

        $transaksi = Transaksi::create([
            'order_id' => $orderId,
            'nama_donatur' => trim($validated['nama_donatur']),
            'email' => $validated['email'] ?? null,
            'jumlah' => $jumlah,
            'keterangan' => $validated['keterangan'] ?? null,
            'id_anak' => $validated['peruntukan'] === 'anak' ? $validated['id_anak'] : null,
            'status' => 'pending',
        ]);

        try {
            $snapToken = $midtrans->createSnapToken($transaksi);
            if ($snapToken) {
                $transaksi->update(['snap_token' => $snapToken]);
            }
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menyiapkan sesi pembayaran. Silakan periksa konfigurasi atau coba lagi.');
        }

        return redirect()->route('donasi.pembayaran', $transaksi->order_id);
    }

    public function pembayaran(string $orderId, MidtransService $midtrans): View|RedirectResponse
    {
        $transaksi = Transaksi::with('anakAsuh')->where('order_id', $orderId)->firstOrFail();

        if (! $midtrans->isSimulationMode() && $transaksi->status !== 'pending') {
            return redirect()->route('donasi.status', $transaksi->order_id);
        }

        $isSimulation = $midtrans->isSimulationMode();
        $clientKey = (string) config('services.midtrans.client_key');
        $isProduction = (bool) config('services.midtrans.is_production', false);

        return view('public.donasi.pembayaran', compact(
            'transaksi',
            'isSimulation',
            'clientKey',
            'isProduction'
        ));
    }

    public function simulasi(Request $request, string $orderId, MidtransService $midtrans): RedirectResponse
    {
        if (! $midtrans->isSimulationMode()) {
            abort(403, 'Mode simulasi hanya tersedia pada lingkungan local.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:berhasil,gagal,kadaluwarsa'],
        ]);

        $transaksi = Transaksi::where('order_id', $orderId)->firstOrFail();

        $midtrans->prosesPerubahanStatus(
            $transaksi,
            $validated['status'],
            'simulasi_lokal',
            'SIM-' . now()->format('YmdHis'),
            true
        );

        return redirect()->route('donasi.status', $transaksi->order_id);
    }

    public function status(string $orderId): View
    {
        $transaksi = Transaksi::with(['anakAsuh', 'donasi'])
            ->where('order_id', $orderId)
            ->firstOrFail();

        return view('public.donasi.status', compact('transaksi'));
    }

    public function cekStatus(string $orderId): JsonResponse
    {
        $transaksi = Transaksi::where('order_id', $orderId)->firstOrFail();

        $labelMap = [
            'pending' => 'Menunggu Pembayaran',
            'berhasil' => 'Donasi Berhasil Diterima',
            'gagal' => 'Pembayaran Gagal',
            'kadaluwarsa' => 'Waktu Pembayaran Kadaluwarsa',
        ];

        return response()->json([
            'order_id' => $transaksi->order_id,
            'status' => $transaksi->status,
            'status_label' => $labelMap[$transaksi->status] ?? $transaksi->status,
            'payment_type' => $transaksi->payment_type,
            'is_final' => $transaksi->status !== 'pending',
            'updated_at' => $transaksi->updated_at?->format('d M Y, H:i:s'),
        ]);
    }

    public function callback(Request $request, MidtransService $midtrans): JsonResponse
    {
        $orderId = (string) $request->input('order_id', '');
        $statusCode = (string) $request->input('status_code', '');
        $grossAmount = (string) $request->input('gross_amount', '');
        $signatureKey = (string) $request->input('signature_key', '');

        if (! $midtrans->verifySignature($orderId, $statusCode, $grossAmount, $signatureKey)) {
            return response()->json(['message' => 'Signature tidak valid'], 403);
        }

        $transaksi = Transaksi::where('order_id', $orderId)->first();

        if (! $transaksi) {
            return response()->json(['message' => 'Transaksi tidak ditemukan'], 404);
        }

        $transactionStatus = (string) $request->input('transaction_status', '');
        $fraudStatus = (string) $request->input('fraud_status', '');
        $paymentType = (string) $request->input('payment_type', '');
        $transactionId = (string) $request->input('transaction_id', '');

        $statusBaru = 'pending';

        if ($transactionStatus === 'capture') {
            $statusBaru = $fraudStatus === 'accept' ? 'berhasil' : 'gagal';
        } elseif ($transactionStatus === 'settlement') {
            $statusBaru = 'berhasil';
        } elseif ($transactionStatus === 'pending') {
            $statusBaru = 'pending';
        } elseif ($transactionStatus === 'expire') {
            $statusBaru = 'kadaluwarsa';
        } elseif (in_array($transactionStatus, ['deny', 'cancel', 'failure'], true)) {
            $statusBaru = 'gagal';
        }

        $midtrans->prosesPerubahanStatus(
            $transaksi,
            $statusBaru,
            $paymentType !== '' ? $paymentType : null,
            $transactionId !== '' ? $transactionId : null
        );

        return response()->json(['message' => 'Callback diproses']);
    }
}