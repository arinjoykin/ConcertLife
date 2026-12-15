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
        $table->string('age_limit', 5)->default('0+')->after('genre');
    });
}
public function down()
{
    Schema::table('concerts', function (Blueprint $table) {
        $table->dropColumn('age_limit');
    });
}
};
