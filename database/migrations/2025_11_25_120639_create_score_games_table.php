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
        Schema::create('score_games', function (Blueprint $table) {
            $table->id();
            $table->integer('id_artclGame');
            $table->integer('id_user');
            $table->string('img', 255)->nullable();
            $table->integer('score');
            $table->dateTime('finishDate');
            $table->text('desc')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('score_games');
    }
};
