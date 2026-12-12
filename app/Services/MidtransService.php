<?php

namespace App\Services;

use App\Models\Donasi;
use App\Models\Transaksi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class MidtransService
{
    public function isSimulationMode(): bool
    {
        return app()->environment('local') && empty(config('services.midtrans.server_key'));
    }

    public function createSnapToken(Transaksi $transaksi): ?string
    {
        if ($this->isSimulationMode()) {
            return null;
        }

        $serverKey = (string) config('services.midtrans.server_key');
        $isProduction = (bool) config('services.midtrans.is_production', false);

        $endpoint = $isProduction
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

        $payload = [
            'transaction_details' => [
                'order_id' => $transaksi->order_id,
                'gross_amount' => (int) $transaksi->jumlah,
            ],
            'customer_details' => [
                'first_name' => $transaksi->nama_donatur,
                'email' => $transaksi->email ?: 'donatur@baleasuh.or.id',
            ],
            'item_details' => [
                [
                    'id' => 'DONASI-' . $transaksi->id,
                    'price' => (int) $transaksi->jumlah,
                    'quantity' => 1,
                    'name' => $transaksi->anakAsuh
                        ? 'Donasi untuk ' . $transaksi->anakAsuh->nama_anak
                        : 'Donasi Umum ' . config('panti.nama'),
                ],
            ],
            'callbacks' => [
                'finish' => route('donasi.status', $transaksi->order_id),
            ],
        ];

        $response = Http::withBasicAuth($serverKey, '')
            ->acceptJson()
            ->timeout(15)
            ->post($endpoint, $payload);

        if (! $response->successful() || ! $response->json('token')) {
            throw new RuntimeException('Gagal membuat Snap Token Midtrans.');
        }

        return (string) $response->json('token');
    }

    public function verifySignature(
        string $orderId,
        string $statusCode,
        string $grossAmount,
        string $signatureKey
    ): bool {
        $serverKey = (string) config('services.midtrans.server_key');

        if ($serverKey === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        return hash_equals($expected, $signatureKey);
    }

    public function prosesPerubahanStatus(
        Transaksi $transaksi,
        string $statusBaru,
        ?string $paymentType = null,
        ?string $transactionId = null,
        bool $allowOverride = false
    ): Transaksi {
        return DB::transaction(function () use ($transaksi, $statusBaru, $paymentType, $transactionId, $allowOverride) {
            $locked = Transaksi::where('id', $transaksi->id)->lockForUpdate()->firstOrFail();

            if (! $allowOverride && $locked->status === 'berhasil' && $statusBaru !== 'berhasil') {
                return $locked;
            }

            $locked->status = $statusBaru;

            if ($paymentType !== null) {
                $locked->payment_type = $paymentType;
            }

            if ($transactionId !== null) {
                $locked->transaction_id = $transactionId;
            }

            $locked->save();

            if ($statusBaru === 'berhasil') {
                Donasi::firstOrCreate(
                    ['id_transaksi' => $locked->id],
                    [
                        'id_user' => null,
                        'id_anak' => $locked->id_anak,
                        'nama_donatur' => $locked->nama_donatur,
                        'jenis_donasi' => 'Uang',
                        'nilai' => $locked->jumlah,
                        'keterangan_barang' => $locked->keterangan,
                        'tanggal' => now()->toDateString(),
                        'sumber' => 'Online',
                    ]
                );
            } else {
                Donasi::where('id_transaksi', $locked->id)->delete();
            }

            return $locked;
        });
    }
}