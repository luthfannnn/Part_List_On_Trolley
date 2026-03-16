<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('master_data', function (Blueprint $table) {
            $table->softDeletes(); // Menambahkan deleted_at ke tabel master_data
        });
    }

    public function down()
    {
        Schema::table('master_data', function (Blueprint $table) {
            $table->dropSoftDeletes();
        });
    }
};