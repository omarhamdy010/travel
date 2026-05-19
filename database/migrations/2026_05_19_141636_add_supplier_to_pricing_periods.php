<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::table('pricing_periods', function (Blueprint $table) {
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete();
        });
    }
    public function down(): void {
        Schema::table('pricing_periods', function (Blueprint $table) {
            $table->dropColumn('supplier_id');
        });
    }
};
