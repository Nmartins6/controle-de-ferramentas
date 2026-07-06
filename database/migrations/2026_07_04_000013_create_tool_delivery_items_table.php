<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tool_delivery_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tool_delivery_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tool_type_id')->constrained()->restrictOnDelete();
            $table->decimal('quantity', 10, 2);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['tool_delivery_id', 'tool_type_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tool_delivery_items');
    }
};
