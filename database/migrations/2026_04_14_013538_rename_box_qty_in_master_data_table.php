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
    Schema::table('master_data', function (Blueprint $table) {
        $table->renameColumn('box_qty', 'qty_in_trolley');
    });
}

public function down()
{
    Schema::table('master_data', function (Blueprint $table) {
        $table->renameColumn('qty_in_trolley', 'box_qty');
    });
}
};
