<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
  public function up(): void
{
    Schema::create('pelanggan', function (Blueprint $table) {
        $table->increments('id');
        $table->string('kode_pelanggan', 20)->unique();
        $table->string('nama', 100);
        $table->string('no_hp', 15);
        $table->text('alamat');
        $table->string('no_ktp', 20)->unique();
        $table->string('keterangan', 255)->nullable();
        $table->timestamp('created_at')->useCurrent();
        $table->timestamp('updated_at')->nullable();
    });
}
};
