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
        Schema::create('store_visits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bar_id')->constrained()->cascadeOnDelete();
            $table->foreignId('table_id')->nullable()->constrained('table_qr_codes')->nullOnDelete();
            $table->foreignId('staff_id')->nullable()->constrained()->nullOnDelete();
            $table->uuid('visit_token')->unique();
            $table->string('ip_address')->nullable();
            $table->enum('status', ['active','completed','expired'])->default('active');
            $table->timestamp('expires_at')->nullable()->index();
            $table->timestamps();
            $table->index(['bar_id','status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('store_visits');
    }
};
