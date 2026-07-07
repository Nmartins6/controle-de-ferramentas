<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_profiles', function (Blueprint $table): void {
            $table
                ->foreignId('maintenance_team_id')
                ->nullable()
                ->after('position_id')
                ->constrained('maintenance_teams')
                ->nullOnDelete();

            $table->index(['maintenance_team_id', 'active']);
        });
    }

    public function down(): void
    {
        Schema::table('employee_profiles', function (Blueprint $table): void {
            $table->dropIndex(['maintenance_team_id', 'active']);
            $table->dropConstrainedForeignId('maintenance_team_id');
        });
    }
};
