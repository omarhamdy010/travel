<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pricing_periods', function (Blueprint $table) {
            $table->id();
            $table->foreignId('hotel_id')->constrained()->cascadeOnDelete();
            $table->string('period_name')->nullable();
            $table->date('from_date');
            $table->date('to_date');
            $table->unsignedInteger('sgl_price')->default(0);
            $table->unsignedInteger('dbl_price')->default(0);
            $table->unsignedInteger('tpl_price')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pricing_periods');
    }
};
