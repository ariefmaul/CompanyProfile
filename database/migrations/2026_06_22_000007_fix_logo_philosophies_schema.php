<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Align `logo_philosophies` table schema with application config:
        // config/cms.php expects: philosophy_title, description
        // older schema used column: content (NOT NULL)

        Schema::table('logo_philosophies', function (Blueprint $table): void {
            if (Schema::hasColumn('logo_philosophies', 'content') && ! Schema::hasColumn('logo_philosophies', 'description')) {
                $table->renameColumn('content', 'description');
            }

            if (Schema::hasColumn('logo_philosophies', 'description')) {
                $table->longText('description')->nullable()->change();
            }

            if (Schema::hasColumn('logo_philosophies', 'content')) {
                $table->text('content')->nullable()->change();
            }

            // If old `title` exists instead of `philosophy_title`, we could rename,
            // but your earlier refine migration already handles philosophy_title.
        });
    }

    public function down(): void
    {
        Schema::table('logo_philosophies', function (Blueprint $table): void {
            if (Schema::hasColumn('logo_philosophies', 'content') && ! Schema::hasColumn('logo_philosophies', 'description')) {
                $table->renameColumn('content', 'description');
            }

            if (Schema::hasColumn('logo_philosophies', 'description')) {
                $table->longText('description')->nullable()->change();
            }

            if (Schema::hasColumn('logo_philosophies', 'content')) {
                $table->text('content')->nullable()->change();
            }
        });
    }
};
