<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('studios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cinema_id')->constrained()->onDelete('cascade');
            $table->string('name'); // e.g. "Studio 1", "Premiere 1"
            $table->enum('type', ['regular', 'premiere', 'imax', 'deluxe'])->default('regular');
            $table->integer('capacity')->default(100);
            $table->integer('rows')->default(10);
            $table->integer('cols')->default(10);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('studios');
    }
};
