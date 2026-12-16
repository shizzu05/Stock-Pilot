<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('condition_inspections', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items')->cascadeOnDelete();
            $table->foreignId('inspected_by')->constrained('users');
            $table->date('inspection_date');
            $table->enum('condition_result', ['good', 'fair', 'damaged', 'lost', 'under_maintenance', 'unavailable']);
            $table->text('notes')->nullable();
            $table->boolean('triggers_status_change')->default(false);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('condition_inspections');
    }
};
