<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('concerts', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('artist');
            $table->dateTime('concert_date');
            $table->string('venue');
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->integer('total_tickets');
            $table->integer('available_tickets');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('concerts');
    }
};