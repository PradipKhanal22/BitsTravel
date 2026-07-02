<?php

namespace App\Services;

use App\Models\Setting;

class SettingService
{
    public function get(string $key, mixed $default = null): mixed
    {
        return Setting::get($key, $default);
    }

    public function set(string $key, mixed $value, string $group = 'general'): void
    {
        Setting::set($key, $value, $group);
    }

    public function getGroup(string $group): array
    {
        return Setting::getGroup($group);
    }

    public function getCompanyInfo(): array
    {
        return [
            'name' => $this->get('company_name', 'BitsTravel'),
            'tagline' => $this->get('company_tagline', 'Your Trusted Travel Partner'),
            'email' => $this->get('company_email', 'info@bitstravel.com'),
            'phone' => $this->get('company_phone', '+1 234 567 890'),
            'address' => $this->get('company_address', '123 Travel Street, City'),
            'logo' => $this->get('company_logo'),
            'favicon' => $this->get('company_favicon'),
        ];
    }

    public function getSocialLinks(): array
    {
        return [
            'facebook' => $this->get('social_facebook'),
            'twitter' => $this->get('social_twitter'),
            'instagram' => $this->get('social_instagram'),
            'youtube' => $this->get('social_youtube'),
            'linkedin' => $this->get('social_linkedin'),
        ];
    }

    public function getSEO(): array
    {
        return [
            'meta_title' => $this->get('seo_meta_title', 'BitsTravel - Travel & Tour Booking'),
            'meta_description' => $this->get('seo_meta_description'),
            'meta_keywords' => $this->get('seo_meta_keywords'),
            'google_analytics' => $this->get('seo_google_analytics'),
        ];
    }
}
