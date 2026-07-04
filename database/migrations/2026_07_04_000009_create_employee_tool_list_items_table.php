<?php

use App\Enums\EmployeeToolListItemCondition;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_tool_list_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('employee_tool_list_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tool_type_id')->constrained()->restrictOnDelete();
            $table->decimal('quantity', 10, 2);
            $table->string('condition')->default(EmployeeToolListItemCondition::Good->value)->index();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['employee_tool_list_id', 'tool_type_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_tool_list_items');
    }
};
