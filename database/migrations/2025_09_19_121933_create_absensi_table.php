<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('absensi', function (Blueprint $table) {
    $table->id();
    $table->bigInteger('user_id'); // signed, biar match dengan tbl_login.id
    $table->foreign('user_id')
          ->references('id')->on('tbl_login')
          ->onDelete('cascade');

    $table->date('tanggal');
    $table->time('jam_masuk');
    $table->time('jam_keluar')->nullable();
    $table->string('keterangan')->nullable();
    $table->timestamps();
});
    }

    public function down(): void {
        Schema::dropIfExists('absensi');
    }
};
