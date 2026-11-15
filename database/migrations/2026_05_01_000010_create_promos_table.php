<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('promos', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');
            $table->string('badge_text')->default('PROMO'); // e.g. "PROMO SPESIAL", "COMBO DEAL"
            $table->string('badge_color')->default('#f59e0b'); // badge background color
            $table->string('gradient_from')->default('#0d9488'); // gradient start color
            $table->string('gradient_to')->default('#134e4a');   // gradient end color
            $table->string('icon')->default('fas fa-gift');       // FontAwesome icon class
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('promos');
    }
};
