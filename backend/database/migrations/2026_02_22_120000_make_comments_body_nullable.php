<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE comments MODIFY body TEXT NULL');
        } elseif ($driver === 'pgsql') {
            DB::statement('ALTER TABLE comments ALTER COLUMN body DROP NOT NULL');
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();
        if ($driver === 'mysql') {
            DB::statement('ALTER TABLE comments MODIFY body TEXT NOT NULL');
        } elseif ($driver === 'pgsql') {
            DB::statement('ALTER TABLE comments ALTER COLUMN body SET NOT NULL');
        }
    }
};
