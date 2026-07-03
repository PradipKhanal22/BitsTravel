<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\UploadService;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function __construct(protected UploadService $upload) {}
    public function general()
    {
        $settings = Setting::getGroup('general');
        $company = Setting::getGroup('company');
        return view('admin.settings.general', compact('settings', 'company'));
    }

    public function updateGeneral(Request $request)
    {
        $data = $request->validate([
            'site_name' => 'nullable|string|max:255',
            'site_tagline' => 'nullable|string|max:255',
            'site_email' => 'nullable|email|max:255',
            'site_phone' => 'nullable|string|max:20',
            'site_address' => 'nullable|string|max:500',
            'maintenance_mode' => 'boolean',
        ]);

        foreach ($data as $key => $value) {
            Setting::set($key, $value, 'general');
        }

        return redirect()->route('admin.settings.general')
            ->with('success', 'Settings updated successfully.');
    }

    public function company()
    {
        $company = Setting::getGroup('company');
        return view('admin.settings.company', compact('company'));
    }

    public function updateCompany(Request $request)
    {
        $data = $request->validate([
            'company_name' => 'nullable|string|max:255',
            'company_tagline' => 'nullable|string|max:255',
            'company_email' => 'nullable|email|max:255',
            'company_phone' => 'nullable|string|max:20',
            'company_address' => 'nullable|string|max:500',
            'company_logo' => 'nullable|image|max:2048',
            'company_favicon' => 'nullable|image|max:1024',
            'google_maps' => 'nullable|string',
        ]);

        if ($request->hasFile('company_logo')) {
            $data['company_logo'] = $this->upload->uploadCompressed($request->file('company_logo'), 'settings');
        }

        if ($request->hasFile('company_favicon')) {
            $data['company_favicon'] = $this->upload->uploadCompressed($request->file('company_favicon'), 'settings');
        }

        foreach ($data as $key => $value) {
            Setting::set($key, $value, 'company');
        }

        return redirect()->route('admin.settings.company')
            ->with('success', 'Company settings updated successfully.');
    }

    public function email()
    {
        $email = Setting::getGroup('email');
        return view('admin.settings.email', compact('email'));
    }

    public function updateEmail(Request $request)
    {
        $data = $request->validate([
            'smtp_host' => 'nullable|string|max:255',
            'smtp_port' => 'nullable|integer',
            'smtp_username' => 'nullable|string|max:255',
            'smtp_password' => 'nullable|string|max:255',
            'smtp_encryption' => 'nullable|in:tls,ssl',
            'from_name' => 'nullable|string|max:255',
            'from_email' => 'nullable|email|max:255',
        ]);

        foreach ($data as $key => $value) {
            Setting::set($key, $value, 'email');
        }

        return redirect()->route('admin.settings.email')
            ->with('success', 'Email settings updated successfully.');
    }

    public function social()
    {
        $social = Setting::getGroup('social');
        return view('admin.settings.social', compact('social'));
    }

    public function updateSocial(Request $request)
    {
        $data = $request->validate([
            'social_facebook' => 'nullable|url|max:255',
            'social_twitter' => 'nullable|url|max:255',
            'social_instagram' => 'nullable|url|max:255',
            'social_youtube' => 'nullable|url|max:255',
            'social_linkedin' => 'nullable|url|max:255',
        ]);

        foreach ($data as $key => $value) {
            Setting::set($key, $value, 'social');
        }

        return redirect()->route('admin.settings.social')
            ->with('success', 'Social media settings updated successfully.');
    }

    public function seo()
    {
        $seo = Setting::getGroup('seo');
        return view('admin.settings.seo', compact('seo'));
    }

    public function updateSeo(Request $request)
    {
        $data = $request->validate([
            'seo_meta_title' => 'nullable|string|max:255',
            'seo_meta_description' => 'nullable|string|max:500',
            'seo_meta_keywords' => 'nullable|string|max:255',
            'seo_google_analytics' => 'nullable|string',
            'seo_schema_json' => 'nullable|string',
        ]);

        foreach ($data as $key => $value) {
            Setting::set($key, $value, 'seo');
        }

        return redirect()->route('admin.settings.seo')
            ->with('success', 'SEO settings updated successfully.');
    }

    public function analytics()
    {
        $analytics = Setting::getGroup('analytics');
        return view('admin.settings.analytics', compact('analytics'));
    }

    public function updateAnalytics(Request $request)
    {
        $data = $request->validate([
            'google_analytics_id' => 'nullable|string|max:255',
            'facebook_pixel_id' => 'nullable|string|max:255',
        ]);

        foreach ($data as $key => $value) {
            Setting::set($key, $value, 'analytics');
        }

        return redirect()->route('admin.settings.analytics')
            ->with('success', 'Analytics settings updated successfully.');
    }
}
