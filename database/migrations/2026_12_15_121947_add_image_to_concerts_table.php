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
            $table->string('image', 500)->nullable()->after('description');
        });
    }

    public function down()
    {
        Schema::table('concerts', function (Blueprint $table) {
            $table->dropColumn('image');
        });
    }
};
