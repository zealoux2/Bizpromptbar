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
        Schema::create('table_qr_codes', function (Blueprint $table) {
            $table->id();
        
            $table->foreignId('bar_id')
                  ->constrained()
                  ->cascadeOnDelete();
        
            $table->string('label');
            $table->enum('status', ['active', 'disabled'])->default('active');
        
            $table->string('qr_image_path')->nullable();
            $table->string('qr_link')->unique();
            $table->string('unique_code')->unique();
        
            $table->unsignedInteger('scans_today')->default(0);
            $table->unsignedBigInteger('scans_total')->default(0);
        
            $table->timestamp('last_scanned_at')->nullable();
        
            $table->timestamps();
        
            // Indexes
            $table->index('bar_id');
            $table->index('status');
            $table->index('last_scanned_at');
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_qr_codes');
    }
};
