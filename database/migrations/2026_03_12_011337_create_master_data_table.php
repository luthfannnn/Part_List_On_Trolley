<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('master_data', function (Blueprint $table) {
            $table->id();
            $table->string('car_brand');
            $table->string('part_number')->nullable();
            $table->string('part_name_china')->nullable();
            $table->string('part_name')->nullable();
            $table->string('packaging_size')->nullable();
            $table->string('snp')->nullable();
            $table->string('line_side_capacity')->nullable();
            $table->string('part_category')->nullable();
            $table->string('packaging')->nullable();
            $table->string('model')->nullable();
            $table->string('co_unq')->nullable();
            $table->string('color_code')->nullable();
            $table->string('color_name')->nullable();
            $table->string('handling_method')->nullable();
            $table->string('supply_method')->nullable();
            $table->string('usage_qty')->nullable();
            
            // INI KUNCI FLEKSIBILITASNYA: Tipe data JSON untuk menyimpan berapapun custom headernya
            $table->json('model_usages')->nullable(); 

            $table->string('multi_usage_station')->nullable();
            $table->string('adjust_working_station')->nullable();
            $table->string('nomor_trolley')->nullable();
            $table->string('rack')->nullable();
            $table->string('packaging_type')->nullable();
            $table->string('box_qty')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('master_data');
    }
};