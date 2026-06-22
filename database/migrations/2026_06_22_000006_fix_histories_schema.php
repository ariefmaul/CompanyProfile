<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Align `histories` table schema with application config:
        // config/cms.php expects fields: title, description, image_path, sort_order
        // older schema used column: content (NOT NULL)

        Schema::table('histories', function (Blueprint $table): void {
            // If the new `description` column doesn't exist yet, rename content -> description.
            if (Schema::hasColumn('histories', 'content') && ! Schema::hasColumn('histories', 'description')) {
                $table->renameColumn('content', 'description');
            }

            if (Schema::hasColumn('histories', 'description')) {
                $table->longText('description')->nullable()->change();
            }

            if (Schema::hasColumn('histories', 'content')) {
                $table->text('content')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('histories', function (Blueprint $table): void {
            if (Schema::hasColumn('histories', 'content') && ! Schema::hasColumn('histories', 'description')) {
                $table->renameColumn('content', 'description');
            }

            if (Schema::hasColumn('histories', 'description')) {
                $table->longText('description')->nullable()->change();
            }

            if (Schema::hasColumn('histories', 'content')) {
                $table->text('content')->nullable()->change();
            }
        });
    }
};
