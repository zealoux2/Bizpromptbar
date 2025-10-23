<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Make sure the bar_id column exists first
            if (!Schema::hasColumn('users', 'bar_id')) {
                $table->unsignedBigInteger('bar_id')->nullable()->after('id');
            }

            // Add the foreign key constraint
            $table->foreign('bar_id')
                  ->references('id')
                  ->on('bars')
                  ->nullOnDelete(); // or ->cascadeOnDelete() if you prefer
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['bar_id']);
        });
    }
};
