<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->string('client_name')->nullable();
            $table->foreignId('hotel_id')->constrained();
            $table->date('check_in');
            $table->unsignedSmallInteger('nights');
            $table->unsignedTinyInteger('children_count')->default(0);
            $table->decimal('markup_percentage', 5, 2)->default(0);
            $table->unsignedBigInteger('base_total')->default(0);
            $table->unsignedBigInteger('grand_total')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};
