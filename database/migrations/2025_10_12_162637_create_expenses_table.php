<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bar_id')->constrained('bars')->onDelete('cascade');
            $table->string('title');
            $table->decimal('amount', 15, 2);
            $table->text('description')->nullable();
            $table->enum('type', ['loss', 'expense'])->default('expense');
            $table->timestamps();

            $table->index('bar_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
