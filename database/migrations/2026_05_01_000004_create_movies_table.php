<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('genre');
            $table->integer('duration'); // in minutes
            $table->string('rating')->default('SU'); // SU, R13, D17, D21
            $table->text('synopsis')->nullable();
            $table->string('poster')->nullable();
            $table->string('trailer_url')->nullable();
            $table->date('release_date')->nullable();
            $table->enum('status', ['now_showing', 'coming_soon', 'ended'])->default('now_showing');
            $table->string('format')->default('2D'); // 2D, 3D, IMAX
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
