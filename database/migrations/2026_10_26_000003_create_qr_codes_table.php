<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('qr_codes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->unique()->constrained('items')->cascadeOnDelete();
            $table->text('qr_data'); // The encoded URL
            $table->string('qr_image_path', 500)->nullable();
            $table->timestamp('generated_at')->useCurrent();
            $table->foreignId('generated_by')->constrained('users');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('qr_codes');
    }
};
