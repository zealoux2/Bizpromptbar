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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bar_id')->constrained()->cascadeOnDelete();
            $table->string('phone')->nullable();
            $table->string('name')->nullable();
            $table->string('customer_token', 100)->unique();
            $table->unsignedInteger('loyalty_points')->default(0);
            $table->boolean('sms_opt_in')->default(false);
            $table->timestamps();
            
            $table->unique(['bar_id', 'phone']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
