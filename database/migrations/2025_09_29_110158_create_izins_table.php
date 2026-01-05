<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
    Schema::create('izins', function (Blueprint $table) {
    $table->bigIncrements('id');
    $table->bigInteger('user_id')->unsigned(); // wajib unsigned
    $table->date('tanggal');
    $table->string('alasan', 255)->nullable();
    $table->timestamps();

    // Foreign key
    $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    });

    }

    public function down(): void
    {
        Schema::dropIfExists('izins');
    }
};
