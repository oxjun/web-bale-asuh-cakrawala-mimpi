<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donasi', function (Blueprint $table) {
            $table->id('id_donasi');
            $table->foreignId('id_user')
                ->nullable()
                ->constrained('users', 'id_user')
                ->nullOnDelete();
            $table->foreignId('id_anak')
                ->nullable()
                ->constrained('anak_asuh', 'id_anak')
                ->nullOnDelete();
            $table->foreignId('id_transaksi')
                ->nullable()
                ->unique()
                ->constrained('transaksi', 'id')
                ->nullOnDelete();
            $table->string('nama_donatur', 120);
            $table->enum('jenis_donasi', ['Uang', 'Barang']);
            $table->unsignedBigInteger('nilai')->default(0);
            $table->text('keterangan_barang')->nullable();
            $table->date('tanggal');
            $table->enum('sumber', ['Offline', 'Online']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donasi');
    }
};