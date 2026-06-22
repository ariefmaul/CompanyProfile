<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Align `missions` table schema with application config:
        // config/cms.php expects fields: mission, sort_order
        // older schema used column: content (NOT NULL)

        Schema::table('missions', function (Blueprint $table): void {
            if (Schema::hasColumn('missions', 'content') && ! Schema::hasColumn('missions', 'mission')) {
                $table->renameColumn('content', 'mission');
            }

            if (Schema::hasColumn('missions', 'mission')) {
                $table->longText('mission')->nullable()->change();
            }

            if (Schema::hasColumn('missions', 'content')) {
                $table->text('content')->nullable()->change();
            }
        });
    }

    public function down(): void
    {
        Schema::table('missions', function (Blueprint $table): void {
            if (Schema::hasColumn('missions', 'content') && ! Schema::hasColumn('missions', 'mission')) {
                $table->renameColumn('content', 'mission');
            }

            if (Schema::hasColumn('missions', 'mission')) {
                $table->longText('mission')->nullable()->change();
            }

            if (Schema::hasColumn('missions', 'content')) {
                $table->text('content')->nullable()->change();
            }
        });
    }
};
