<?php

use App\Enums\EmployeeToolListStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_tool_lists', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('employee_profile_id')->constrained()->restrictOnDelete();
            $table->string('status')->default(EmployeeToolListStatus::PendingInitialSetup->value)->index();
            $table->boolean('active')->default(true)->index();
            $table->timestamp('last_reviewed_at')->nullable();
            $table->date('review_due_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['employee_profile_id', 'active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_tool_lists');
    }
};
