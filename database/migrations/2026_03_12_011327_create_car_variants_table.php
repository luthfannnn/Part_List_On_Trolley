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
            $table->string('brand'); 
            $table->string('variant_name'); 
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('car_variants');
    }
};
