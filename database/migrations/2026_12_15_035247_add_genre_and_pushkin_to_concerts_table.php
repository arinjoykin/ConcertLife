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
    Schema::table('concerts', function (Blueprint $table) {
        $table->string('genre')->nullable()->after('artist');
        $table->boolean('pushkin_card')->default(false)->after('genre');
    });
}

public function down()
{
    Schema::table('concerts', function (Blueprint $table) {
        $table->dropColumn(['genre', 'pushkin_card']);
    });
}
};
