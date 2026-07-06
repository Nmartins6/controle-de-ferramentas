<?php

use App\Enums\ToolIncidentStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tool_incidents', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('employee_profile_id')->constrained()->restrictOnDelete();
            $table->foreignId('reported_by_user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('tool_type_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('employee_tool_list_item_id')->nullable()->constrained()->nullOnDelete();
            $table->string('type')->index();
            $table->string('status')->default(ToolIncidentStatus::Open->value)->index();
            $table->text('description');
            $table->text('resolution_notes')->nullable();
            $table->foreignId('resolved_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['employee_profile_id', 'status']);
            $table->index(['tool_type_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tool_incidents');
    }
};
