<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('maintenance_teams', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->foreignId('manager_user_id')->constrained('users')->restrictOnDelete();
            $table->boolean('active')->default(true)->index();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['manager_user_id', 'active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('maintenance_teams');
    }
};
