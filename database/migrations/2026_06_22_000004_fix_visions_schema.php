<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Align `visions` table schema with application config:
        // config/cms.php expects fields: vision, sort_order
        // but older schema used column: content (NOT NULL)

        Schema::table('visions', function (Blueprint $table): void {
            if (Schema::hasColumn('visions', 'content') && ! Schema::hasColumn('visions', 'vision')) {
                // If the new column doesn't exist yet, rename `content` -> `vision`.
                $table->renameColumn('content', 'vision');
            }

            // Ensure `vision` is present and is nullable-friendly.
            if (Schema::hasColumn('visions', 'vision')) {
                // If your app validation requires it, you can remove nullable().
                // But the immediate goal is to avoid "no default value" errors.
                $table->longText('vision')->nullable()->change();
            }

            // If `content` still exists (e.g. both columns exist), make it nullable.
            if (Schema::hasColumn('visions', 'content')) {
                $table->text('content')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('visions', function (Blueprint $table): void {
            if (Schema::hasColumn('visions', 'content') && ! Schema::hasColumn('visions', 'vision')) {
                $table->renameColumn('content', 'vision');
            }

            if (Schema::hasColumn('visions', 'vision')) {
                $table->longText('vision')->nullable()->change();
            }

            if (Schema::hasColumn('visions', 'content')) {
                $table->text('content')->nullable()->change();
            }
        });
    }
};
