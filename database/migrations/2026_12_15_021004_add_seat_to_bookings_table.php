<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
   public function up()
{
    Schema::table('bookings', function (Blueprint $table) {
        $table->integer('row')->nullable()->after('concert_id');
        $table->integer('seat')->nullable()->after('row');
    });
}

public function down()
{
    Schema::table('bookings', function (Blueprint $table) {
        $table->dropColumn(['row', 'seat']);
    });
}
};
