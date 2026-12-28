<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('rental', function (Blueprint $table) {
        $table->increments('id');
        $table->unsignedInteger('pelanggan_id');
        $table->unsignedInteger('user_id');
        $table->unsignedInteger('mobil_id');
        $table->date('tanggal_sewa');
        $table->date('tanggal_kembali');
        $table->integer('total_hari');
        $table->integer('total_bayar');
        $table->enum('status', ['disewa', 'selesai'])->default('disewa');
        $table->string('keterangan', 255)->nullable();
        $table->timestamps();

        // Foreign Keys
        $table->foreign('pelanggan_id')->references('id')->on('pelanggan')->onDelete('cascade');
        $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        $table->foreign('mobil_id')->references('id')->on('mobil')->onDelete('cascade');
    });
}
};
