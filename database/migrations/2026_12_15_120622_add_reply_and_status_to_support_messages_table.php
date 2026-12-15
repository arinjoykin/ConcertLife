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
    Schema::table('support_messages', function (Blueprint $table) {
        $table->text('reply')->nullable()->after('message');
        $table->string('status', 20)->default('pending')->after('reply');
    });
}

public function down()
{
    Schema::table('support_messages', function (Blueprint $table) {
        $table->dropColumn(['reply', 'status']);
    });
}
};
