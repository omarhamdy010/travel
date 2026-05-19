<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quote_rooms', function (Blueprint $table) {
            $table->id();
            $table->foreignId('quote_id')->constrained()->cascadeOnDelete();
            $table->enum('room_type', ['sgl', 'dbl', 'tpl']);
            $table->unsignedTinyInteger('quantity')->default(1);
            $table->foreignId('supplement_id')->nullable()->constrained('room_supplements')->nullOnDelete();
            $table->unsignedInteger('price_per_night')->default(0);
            $table->unsignedInteger('supplement_per_night')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_rooms');
    }
};
