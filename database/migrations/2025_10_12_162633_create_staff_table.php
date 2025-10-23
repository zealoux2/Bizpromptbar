<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('staff', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bar_id')->constrained('bars')->onDelete('cascade');
            $table->string('name');
            $table->string('email')->nullable()->unique();
            $table->string('phone_number')->nullable();
            $table->enum('role', ['supervisor', 'worker'])->default('worker');
            $table->string('password')->nullable();
            $table->string('qr_code')->nullable();
            $table->string('assigned_table')->nullable();
            $table->unsignedInteger('total_orders_handled')->default(0);
            $table->decimal('total_sales', 15, 2)->default(0);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff');
    }
};
