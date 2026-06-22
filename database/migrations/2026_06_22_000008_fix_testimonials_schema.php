<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Align `testimonials` table schema with application config:
        // config/cms.php expects: review, client_name
        // older schema used column: content (NOT NULL) and author/company columns

        Schema::table('testimonials', function (Blueprint $table): void {
            if (Schema::hasColumn('testimonials', 'content') && ! Schema::hasColumn('testimonials', 'review')) {
                $table->renameColumn('content', 'review');
            }

            if (Schema::hasColumn('testimonials', 'review')) {
                $table->longText('review')->nullable()->change();
            }

            if (Schema::hasColumn('testimonials', 'content')) {
                $table->text('content')->nullable()->change();
            }

            // client_name was likely handled in your refine migration.
        });
    }

    public function down(): void
    {
        Schema::table('testimonials', function (Blueprint $table): void {
            if (Schema::hasColumn('testimonials', 'content') && ! Schema::hasColumn('testimonials', 'review')) {
                $table->renameColumn('content', 'review');
            }

            if (Schema::hasColumn('testimonials', 'review')) {
                $table->longText('review')->nullable()->change();
            }

            if (Schema::hasColumn('testimonials', 'content')) {
                $table->text('content')->nullable()->change();
            }
        });
    }
};
