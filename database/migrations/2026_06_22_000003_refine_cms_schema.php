<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table): void {
            if (! Schema::hasColumn('settings', 'primary_color')) {
                $table->string('primary_color')->nullable()->after('value');
            }

            if (! Schema::hasColumn('settings', 'secondary_color')) {
                $table->string('secondary_color')->nullable()->after('primary_color');
            }

            if (! Schema::hasColumn('settings', 'company_logo')) {
                $table->string('company_logo')->nullable()->after('secondary_color');
            }

            if (! Schema::hasColumn('settings', 'favicon')) {
                $table->string('favicon')->nullable()->after('company_logo');
            }

            if (! Schema::hasColumn('settings', 'footer_text')) {
                $table->text('footer_text')->nullable()->after('favicon');
            }
        });

        Schema::table('company_profiles', function (Blueprint $table): void {
            if (! Schema::hasColumn('company_profiles', 'company_name')) {
                $table->string('company_name')->nullable()->after('id');
            }

            if (! Schema::hasColumn('company_profiles', 'about_company')) {
                $table->longText('about_company')->nullable()->after('tagline');
            }

            if (! Schema::hasColumn('company_profiles', 'logo_image')) {
                $table->string('logo_image')->nullable()->after('about_company');
            }

            foreach (['email', 'phone', 'whatsapp', 'tiktok', 'instagram', 'facebook', 'linkedin'] as $column) {
                if (! Schema::hasColumn('company_profiles', $column)) {
                    $table->string($column)->nullable()->after('logo_image');
                }
            }

            if (! Schema::hasColumn('company_profiles', 'address')) {
                $table->text('address')->nullable()->after('linkedin');
            }

            if (! Schema::hasColumn('company_profiles', 'google_maps_embed')) {
                $table->text('google_maps_embed')->nullable()->after('address');
            }
        });

        Schema::table('visions', function (Blueprint $table): void {
            if (! Schema::hasColumn('visions', 'company_profile_id')) {
                $table->foreignId('company_profile_id')->nullable()->after('id')->constrained('company_profiles')->nullOnDelete();
            }

            if (! Schema::hasColumn('visions', 'vision')) {
                $table->longText('vision')->nullable()->after('company_profile_id');
            }
        });

        Schema::table('missions', function (Blueprint $table): void {
            if (! Schema::hasColumn('missions', 'company_profile_id')) {
                $table->foreignId('company_profile_id')->nullable()->after('id')->constrained('company_profiles')->nullOnDelete();
            }

            if (! Schema::hasColumn('missions', 'mission')) {
                $table->longText('mission')->nullable()->after('company_profile_id');
            }
        });

        Schema::table('histories', function (Blueprint $table): void {
            if (! Schema::hasColumn('histories', 'company_profile_id')) {
                $table->foreignId('company_profile_id')->nullable()->after('id')->constrained('company_profiles')->nullOnDelete();
            }

            if (! Schema::hasColumn('histories', 'title')) {
                $table->string('title')->nullable()->after('year');
            }

            if (! Schema::hasColumn('histories', 'description')) {
                $table->longText('description')->nullable()->after('title');
            }

            if (! Schema::hasColumn('histories', 'image_path')) {
                $table->string('image_path')->nullable()->after('description');
            }
        });

        Schema::table('logo_philosophies', function (Blueprint $table): void {
            if (! Schema::hasColumn('logo_philosophies', 'company_profile_id')) {
                $table->foreignId('company_profile_id')->nullable()->after('id')->constrained('company_profiles')->nullOnDelete();
            }

            if (! Schema::hasColumn('logo_philosophies', 'logo_image')) {
                $table->string('logo_image')->nullable()->after('company_profile_id');
            }

            if (! Schema::hasColumn('logo_philosophies', 'philosophy_title')) {
                $table->string('philosophy_title')->nullable()->after('logo_image');
            }

            if (! Schema::hasColumn('logo_philosophies', 'description')) {
                $table->longText('description')->nullable()->after('philosophy_title');
            }
        });

        Schema::table('products', function (Blueprint $table): void {
            if (! Schema::hasColumn('products', 'company_profile_id')) {
                $table->foreignId('company_profile_id')->nullable()->after('id')->constrained('company_profiles')->nullOnDelete();
            }

            if (! Schema::hasColumn('products', 'short_description')) {
                $table->text('short_description')->nullable()->after('slug');
            }

            if (! Schema::hasColumn('products', 'full_description')) {
                $table->longText('full_description')->nullable()->after('short_description');
            }

            if (! Schema::hasColumn('products', 'thumbnail_path')) {
                $table->string('thumbnail_path')->nullable()->after('full_description');
            }

            if (! Schema::hasColumn('products', 'technology_stack')) {
                $table->text('technology_stack')->nullable()->after('thumbnail_path');
            }

            if (! Schema::hasColumn('products', 'status')) {
                $table->boolean('status')->default(true)->after('sort_order');
            }
        });

        Schema::table('product_features', function (Blueprint $table): void {
            if (! Schema::hasColumn('product_features', 'company_profile_id')) {
                $table->foreignId('company_profile_id')->nullable()->after('id')->constrained('company_profiles')->nullOnDelete();
            }

            if (! Schema::hasColumn('product_features', 'feature')) {
                $table->text('feature')->nullable()->after('product_id');
            }
        });

        Schema::table('services', function (Blueprint $table): void {
            if (! Schema::hasColumn('services', 'company_profile_id')) {
                $table->foreignId('company_profile_id')->nullable()->after('id')->constrained('company_profiles')->nullOnDelete();
            }

            if (! Schema::hasColumn('services', 'service_name')) {
                $table->string('service_name')->nullable()->after('company_profile_id');
            }

            if (! Schema::hasColumn('services', 'icon')) {
                $table->string('icon')->nullable()->after('service_name');
            }

            if (! Schema::hasColumn('services', 'status')) {
                $table->boolean('status')->default(true)->after('sort_order');
            }
        });

        Schema::table('portfolios', function (Blueprint $table): void {
            if (! Schema::hasColumn('portfolios', 'company_profile_id')) {
                $table->foreignId('company_profile_id')->nullable()->after('id')->constrained('company_profiles')->nullOnDelete();
            }

            if (! Schema::hasColumn('portfolios', 'project_name')) {
                $table->string('project_name')->nullable()->after('company_profile_id');
            }

            if (! Schema::hasColumn('portfolios', 'client')) {
                $table->string('client')->nullable()->after('project_name');
            }

            if (! Schema::hasColumn('portfolios', 'year')) {
                $table->string('year')->nullable()->after('client');
            }

            if (! Schema::hasColumn('portfolios', 'thumbnail_path')) {
                $table->string('thumbnail_path')->nullable()->after('description');
            }

            if (! Schema::hasColumn('portfolios', 'status')) {
                $table->boolean('status')->default(true)->after('sort_order');
            }
        });

        Schema::create('product_images', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('image_path');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('portfolio_images', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('portfolio_id')->constrained()->cascadeOnDelete();
            $table->string('image_path');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('team_members', function (Blueprint $table): void {
            if (! Schema::hasColumn('team_members', 'company_profile_id')) {
                $table->foreignId('company_profile_id')->nullable()->after('id')->constrained('company_profiles')->nullOnDelete();
            }

            if (! Schema::hasColumn('team_members', 'position')) {
                $table->string('position')->nullable()->after('name');
            }

            if (! Schema::hasColumn('team_members', 'photo_path')) {
                $table->string('photo_path')->nullable()->after('position');
            }

            if (! Schema::hasColumn('team_members', 'social_media')) {
                $table->json('social_media')->nullable()->after('bio');
            }

            if (! Schema::hasColumn('team_members', 'status')) {
                $table->boolean('status')->default(true)->after('sort_order');
            }
        });

        Schema::table('testimonials', function (Blueprint $table): void {
            if (! Schema::hasColumn('testimonials', 'company_profile_id')) {
                $table->foreignId('company_profile_id')->nullable()->after('id')->constrained('company_profiles')->nullOnDelete();
            }

            if (! Schema::hasColumn('testimonials', 'client_name')) {
                $table->string('client_name')->nullable()->after('company_profile_id');
            }

            if (! Schema::hasColumn('testimonials', 'photo_path')) {
                $table->string('photo_path')->nullable()->after('client_name');
            }

            if (! Schema::hasColumn('testimonials', 'review')) {
                $table->longText('review')->nullable()->after('photo_path');
            }

            if (! Schema::hasColumn('testimonials', 'rating')) {
                $table->unsignedTinyInteger('rating')->default(5)->after('review');
            }

            if (! Schema::hasColumn('testimonials', 'status')) {
                $table->boolean('status')->default(true)->after('sort_order');
            }
        });

        Schema::create('visitors', function (Blueprint $table): void {
            $table->id();
            $table->string('visitor_key')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->string('path')->nullable();
            $table->timestamp('visited_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitors');
        Schema::dropIfExists('portfolio_images');
        Schema::dropIfExists('product_images');

        Schema::table('testimonials', function (Blueprint $table): void {
            $columns = ['company_profile_id', 'client_name', 'photo_path', 'review', 'rating', 'status'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('testimonials', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('team_members', function (Blueprint $table): void {
            $columns = ['company_profile_id', 'position', 'photo_path', 'social_media', 'status'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('team_members', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('portfolios', function (Blueprint $table): void {
            $columns = ['company_profile_id', 'project_name', 'client', 'year', 'thumbnail_path', 'status'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('portfolios', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('services', function (Blueprint $table): void {
            $columns = ['company_profile_id', 'service_name', 'icon', 'status'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('services', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('product_features', function (Blueprint $table): void {
            $columns = ['company_profile_id', 'feature'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('product_features', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('products', function (Blueprint $table): void {
            $columns = ['company_profile_id', 'short_description', 'full_description', 'thumbnail_path', 'technology_stack', 'status'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('products', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('logo_philosophies', function (Blueprint $table): void {
            $columns = ['company_profile_id', 'logo_image', 'philosophy_title', 'description'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('logo_philosophies', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('histories', function (Blueprint $table): void {
            $columns = ['company_profile_id', 'title', 'description', 'image_path'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('histories', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('missions', function (Blueprint $table): void {
            $columns = ['company_profile_id', 'mission'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('missions', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('visions', function (Blueprint $table): void {
            $columns = ['company_profile_id', 'vision'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('visions', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        Schema::table('company_profiles', function (Blueprint $table): void {
            $columns = ['company_name', 'about_company', 'logo_image'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('company_profiles', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
