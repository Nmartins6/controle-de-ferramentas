<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private const EMPLOYEE_TOOL_LIST_INDEX = 'employee_tool_lists_one_active_per_employee_unique';

    private const STANDARD_TOOL_KIT_INDEX = 'standard_tool_kits_one_active_primary_per_position_unique';

    public function up(): void
    {
        match (DB::getDriverName()) {
            'pgsql' => $this->createPostgresIndexes(),
            'sqlite' => $this->createSqliteIndexes(),
            default => null,
        };
    }

    public function down(): void
    {
        if (! in_array(DB::getDriverName(), ['pgsql', 'sqlite'], true)) {
            return;
        }

        DB::statement('DROP INDEX IF EXISTS '.self::EMPLOYEE_TOOL_LIST_INDEX);
        DB::statement('DROP INDEX IF EXISTS '.self::STANDARD_TOOL_KIT_INDEX);
    }

    private function createPostgresIndexes(): void
    {
        DB::statement(sprintf(
            'CREATE UNIQUE INDEX IF NOT EXISTS %s ON employee_tool_lists (employee_profile_id) WHERE active = true AND deleted_at IS NULL',
            self::EMPLOYEE_TOOL_LIST_INDEX,
        ));

        DB::statement(sprintf(
            'CREATE UNIQUE INDEX IF NOT EXISTS %s ON standard_tool_kits (position_id) WHERE is_primary = true AND active = true AND deleted_at IS NULL',
            self::STANDARD_TOOL_KIT_INDEX,
        ));
    }

    private function createSqliteIndexes(): void
    {
        DB::statement(sprintf(
            'CREATE UNIQUE INDEX IF NOT EXISTS %s ON employee_tool_lists (employee_profile_id) WHERE active = 1 AND deleted_at IS NULL',
            self::EMPLOYEE_TOOL_LIST_INDEX,
        ));

        DB::statement(sprintf(
            'CREATE UNIQUE INDEX IF NOT EXISTS %s ON standard_tool_kits (position_id) WHERE is_primary = 1 AND active = 1 AND deleted_at IS NULL',
            self::STANDARD_TOOL_KIT_INDEX,
        ));
    }
};
