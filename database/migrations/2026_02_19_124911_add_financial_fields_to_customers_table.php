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
        Schema::table('customers', function (Blueprint $table) {
            $table->decimal('total_spent', 12, 2)->default(0)->after('loyalty_points'); 
            $table->decimal('bonus_balance', 12, 2)->default(0)->after('total_spent');
            $table->decimal('total_bonus_awarded', 12, 2)->default(0)->after('bonus_balance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropColumn([
                'total_spent',
                'bonus_balance',
                'total_bonus_awarded',
            ]);
        });
    }
};
