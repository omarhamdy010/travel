<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('hotels', function (Blueprint $table) {
            $table->foreignId('chain_id')->nullable()->constrained('hotel_chains')->nullOnDelete();
            $table->string('image_url')->nullable();
            $table->string('area')->nullable();
        });
    }
    public function down(): void {
        Schema::table('hotels', function (Blueprint $table) {
            $table->dropColumn(['chain_id', 'image_url', 'area']);
        });
    }
};
