<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $tableNames = config('permission.table_names');
        $permissionsTable = $tableNames['permissions'] ?? 'permissions';

        Schema::table($permissionsTable, function (Blueprint $table) {
            if (!Schema::hasColumn($table->getTable(), 'descripcion')) {
                $table->string('descripcion')->nullable()->after('name');
            }
            if (!Schema::hasColumn($table->getTable(), 'modulo')) {
                $table->string('modulo')->nullable()->after('descripcion');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $tableNames = config('permission.table_names');
        $permissionsTable = $tableNames['permissions'] ?? 'permissions';

        Schema::table($permissionsTable, function (Blueprint $table) {
            $table->dropColumn(['descripcion', 'modulo']);
        });
    }
};
