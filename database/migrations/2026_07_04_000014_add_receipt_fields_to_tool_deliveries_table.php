<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tool_deliveries', function (Blueprint $table): void {
            $table->foreignId('confirmed_by_user_id')->nullable()->after('delivered_at')->constrained('users')->nullOnDelete();
            $table->timestamp('confirmed_at')->nullable()->after('confirmed_by_user_id');
            $table->foreignId('refused_by_user_id')->nullable()->after('confirmed_at')->constrained('users')->nullOnDelete();
            $table->timestamp('refused_at')->nullable()->after('refused_by_user_id');
            $table->text('refusal_reason')->nullable()->after('refused_at');
        });
    }

    public function down(): void
    {
        Schema::table('tool_deliveries', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('confirmed_by_user_id');
            $table->dropConstrainedForeignId('refused_by_user_id');
            $table->dropColumn(['confirmed_at', 'refused_at', 'refusal_reason']);
        });
    }
};
