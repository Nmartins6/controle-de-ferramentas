<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('standard_tool_kits', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('position_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('active')->default(true)->index();
            $table->boolean('is_primary')->default(false)->index();
            $table->timestamps();
            $table->softDeletes();

            $table->unique(['position_id', 'name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('standard_tool_kits');
    }
};
