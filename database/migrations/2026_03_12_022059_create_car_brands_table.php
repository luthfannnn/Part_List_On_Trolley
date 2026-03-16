<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        Schema::create('car_brands', function (Blueprint $table) {
            $table->id();
            $table->string('name')->unique();
            $table->timestamps();
        });

        // Insert otomatis ORA dan HAVAL sebagai awalan
        DB::table('car_brands')->insert([
            ['name' => 'ORA', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'HAVAL', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('car_brands');
    }
};
