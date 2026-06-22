<?php

namespace App\Services;

use App\Models\CompanyProfile;
use App\Models\ContactSetting;
use App\Models\History;
use App\Models\LogoPhilosophy;
use App\Models\Mission;
use App\Models\Portfolio;
use App\Models\Product;
use App\Models\SeoSetting;
use App\Models\Service;
use App\Models\Setting;
use App\Models\TeamMember;
use App\Models\Testimonial;
use App\Models\Vision;

class CmsService
{
    public function snapshot(): array
    {
        $company = CompanyProfile::query()->first() ?? new CompanyProfile();
        $contact = ContactSetting::query()->first() ?? new ContactSetting();
        $companyData = array_filter(array_merge(
            $company->toArray(),
            array_filter([
                'email' => $company->email ?? $contact->email ?? null,
                'phone' => $company->phone ?? $contact->phone ?? null,
                'whatsapp' => $company->whatsapp ?? $contact->whatsapp ?? null,
                'tiktok' => $company->tiktok ?? $contact->tiktok ?? null,
                'instagram' => $company->instagram ?? $contact->instagram ?? null,
                'facebook' => $company->facebook ?? $contact->facebook ?? null,
                'linkedin' => $company->linkedin ?? $contact->linkedin ?? null,
                'address' => $company->address ?? $contact->address ?? null,
                'google_maps_embed' => $company->google_maps_embed ?? $contact->google_maps ?? null,
            ], static fn ($value) => filled($value))
        ), static fn ($value) => filled($value));

        return [
            'companyProfile' => (object) $companyData,
            'contact' => $contact,
            'settings' => optional(Setting::query()->first())->toArray() ?? [],
            'seo' => SeoSetting::query()->first(),
            'visions' => Vision::query()->ordered()->get(),
            'missions' => Mission::query()->ordered()->get(),
            'histories' => History::query()->ordered()->get(),
            'logoPhilosophies' => LogoPhilosophy::query()->ordered()->get(),
            'products' => Product::query()->ordered()->get(),
            'services' => Service::query()->ordered()->get(),
            'portfolios' => Portfolio::query()->ordered()->get(),
            'teamMembers' => TeamMember::query()->ordered()->get(),
            'testimonials' => Testimonial::query()->ordered()->get(),
        ];
    }

    public function url(?string $path): ?string
    {
        return $path ? route('media', ['path' => ltrim($path, '/')]) : null;
    }

    public function setting(string $key, mixed $default = null): mixed
    {
        return Setting::query()->where('key', $key)->value('value') ?? $default;
    }
}
