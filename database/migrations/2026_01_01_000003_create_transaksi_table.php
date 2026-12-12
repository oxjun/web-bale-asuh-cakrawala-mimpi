<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('order_id', 64)->unique();
            $table->string('nama_donatur', 120);
            $table->string('email', 120)->nullable();
            $table->unsignedBigInteger('jumlah');
            $table->text('keterangan')->nullable();
            $table->foreignId('id_anak')
                ->nullable()
                ->constrained('anak_asuh', 'id_anak')
                ->nullOnDelete();
            $table->enum('status', ['pending', 'berhasil', 'gagal', 'kadaluwarsa'])->default('pending');
            $table->string('payment_type', 60)->nullable();
            $table->string('transaction_id', 100)->nullable();
            $table->string('snap_token', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};