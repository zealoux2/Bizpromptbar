<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bar_id')->constrained('bars')->onDelete('cascade');
            $table->foreignId('staff_id')->nullable()->constrained('staff')->nullOnDelete();
            $table->foreignId('table_id')->nullable()->constrained('table_qr_code')->nullOnDelete();
            $table->string('store_visit_id')->unique();
            $table->string('order_number')->unique();
            $table->enum('type', ['online', 'offline'])->default('online');
            $table->decimal('total_amount', 15, 2)->default(0);
            $table->decimal('profit', 15, 2)->default(0);
            $table->decimal('loss', 15, 2)->default(0);
            $table->enum('status', ['pending', 'completed', 'cancelled'])->default('pending');
            $table->enum('payment_status', ['paid', 'unpaid'])->default('unpaid');
            $table->timestamps();

            $table->index(['bar_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
