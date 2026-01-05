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
        Schema::table('tbl_login', function (Blueprint $table) {
            $table->boolean('aprove_pembimbing')->default(false)->after('id_sertifikat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('tbl_login', function (Blueprint $table) {
            $table->dropColumn('aprove_pembimbing');
        });
    }
};
