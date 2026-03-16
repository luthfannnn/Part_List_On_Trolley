<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('car_variants', function (Blueprint $table) {
            $table->id();
            $table->string('brand'); // Contoh: 'ORA' atau 'HAVAL'
            $table->string('variant_name'); // Contoh: '8T', 'L5', 'Jolion (HEV)'
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('car_variants');
    }
};
