<?php

use App\Enums\ToolDeliveryStatus;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tool_deliveries', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('employee_profile_id')->constrained()->restrictOnDelete();
            $table->foreignId('tool_request_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('delivered_by_user_id')->constrained('users')->restrictOnDelete();
            $table->string('status')->default(ToolDeliveryStatus::PendingConfirmation->value)->index();
            $table->timestamp('delivered_at');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['employee_profile_id', 'status']);
            $table->index(['tool_request_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tool_deliveries');
    }
};
