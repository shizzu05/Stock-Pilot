<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('custody_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->enum('transaction_type', ['assignment', 'borrowing', 'return', 'transfer']);
            $table->unsignedInteger('quantity')->default(1);
            $table->foreignId('from_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('to_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('recorded_by')->constrained('users');
            $table->date('transaction_date');
            $table->date('expected_return_date')->nullable();
            $table->date('actual_return_date')->nullable();
            $table->enum('condition_before', ['good', 'fair', 'damaged', 'lost'])->nullable();
            $table->enum('condition_after', ['good', 'fair', 'damaged', 'lost'])->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('borrow_request_id')->nullable()->constrained('borrow_requests')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('custody_transactions');
    }
};
