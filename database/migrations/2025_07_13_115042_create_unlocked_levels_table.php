<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('unlocked_levels', function (Blueprint $table) {
                       $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('category'); // e.g., Addition, Subtraction
            $table->integer('level');   // level number
            $table->tinyInteger('stars')->default(0); // 0 to 3
            $table->integer('points')->default(0);    // any score
            $table->timestamps();

            $table->unique(['user_id', 'category', 'level']);

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('unlocked_levels');
    }
};
