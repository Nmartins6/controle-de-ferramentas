<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('standard_tool_kit_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('standard_tool_kit_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tool_type_id')->constrained()->restrictOnDelete();
            $table->decimal('quantity', 10, 2);
            $table->boolean('required')->default(true);
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['standard_tool_kit_id', 'tool_type_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('standard_tool_kit_items');
    }
};
