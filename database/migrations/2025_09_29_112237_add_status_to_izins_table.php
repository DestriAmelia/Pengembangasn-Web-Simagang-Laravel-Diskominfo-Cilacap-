<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
    Schema::table('izins', function (Blueprint $table) {
        $table->string('status')->default('pending')->after('alasan');
    });
    }


    /**
     * Reverse the migrations.
     */
    public function down()
    {
    Schema::table('izins', function (Blueprint $table) {
        $table->dropColumn('status');
    });
    }
};
