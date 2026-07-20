<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('histori_aktivitas', function (Blueprint $table) {
            $table->increments('id_histori');
            $table->unsignedInteger('id_user')->nullable();  // nullable: audit log tetap ada saat user dihapus
            $table->string('nama_user', 50)->nullable();      // disimpan saat log dibuat, tetap ada meski user dihapus
            $table->string('aksi', 50);
            $table->unsignedInteger('id_kategori')->nullable();
            $table->string('item_id', 20)->nullable();         // formatted_id barang (misal "ele0001")
            $table->text('deskripsi');
            $table->timestamp('tanggal')->nullable()->index(); // index: mempercepat query filter tanggal

            $table->foreign('id_user')
                ->references('id_user')->on('users')
                ->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('histori_aktivitas');
    }
};
