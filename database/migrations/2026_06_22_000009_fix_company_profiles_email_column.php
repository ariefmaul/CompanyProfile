<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Ensure `company_profiles.email` exists.
        // Your app config/cms.php expects: email, phone, whatsapp, tiktok, instagram, facebook, linkedin.
        // The error shows `email` column is missing.

        Schema::table('company_profiles', function (Blueprint $table): void {
            if (! Schema::hasColumn('company_profiles', 'email')) {
                $table->string('email')->nullable()->after('company_name');
            }

            // Keep other fields safe as well (in case schema is only partially refined).
            if (! Schema::hasColumn('company_profiles', 'phone')) {
                $table->string('phone')->nullable()->after('email');
            }
            if (! Schema::hasColumn('company_profiles', 'whatsapp')) {
                $table->string('whatsapp')->nullable()->after('phone');
            }
            if (! Schema::hasColumn('company_profiles', 'tiktok')) {
                $table->string('tiktok')->nullable()->after('whatsapp');
            }
            if (! Schema::hasColumn('company_profiles', 'instagram')) {
                $table->string('instagram')->nullable()->after('tiktok');
            }
            if (! Schema::hasColumn('company_profiles', 'facebook')) {
                $table->string('facebook')->nullable()->after('instagram');
            }
            if (! Schema::hasColumn('company_profiles', 'linkedin')) {
                $table->string('linkedin')->nullable()->after('facebook');
            }

            if (! Schema::hasColumn('company_profiles', 'address')) {
                $table->text('address')->nullable()->after('linkedin');
            }
            if (! Schema::hasColumn('company_profiles', 'google_maps_embed')) {
                $table->text('google_maps_embed')->nullable()->after('address');
            }

            // In case earlier migrations used `tagline`/`name` etc and app expects `company_name`.
            if (! Schema::hasColumn('company_profiles', 'company_name')) {
                $table->string('company_name')->nullable()->after('id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('company_profiles', function (Blueprint $table): void {
            // Only drop columns if they exist.
            foreach (['email', 'phone', 'whatsapp', 'tiktok', 'instagram', 'facebook', 'linkedin', 'address', 'google_maps_embed', 'company_name'] as $col) {
                if (Schema::hasColumn('company_profiles', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
