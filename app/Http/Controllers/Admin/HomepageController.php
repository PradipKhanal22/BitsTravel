<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomepageSection;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    public function index()
    {
        $sections = HomepageSection::all()->keyBy('key');
        return view('admin.homepage.index', compact('sections'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'hero_title' => 'nullable|string|max:255',
            'hero_subtitle' => 'nullable|string|max:500',
            'hero_button_text' => 'nullable|string|max:100',
            'hero_button_url' => 'nullable|string|max:255',
            'statistics_title' => 'nullable|string|max:255',
            'features_title' => 'nullable|string|max:255',
            'why_choose_title' => 'nullable|string|max:255',
            'why_choose_content' => 'nullable|string',
            'cta_title' => 'nullable|string|max:255',
            'cta_content' => 'nullable|string',
            'cta_button_text' => 'nullable|string|max:100',
            'cta_button_url' => 'nullable|string|max:255',
            'newsletter_title' => 'nullable|string|max:255',
            'newsletter_content' => 'nullable|string',
        ]);

        foreach ($request->except('_token', '_method') as $key => $value) {
            HomepageSection::set($key, $value);
        }

        return redirect()->route('admin.homepage.index')
            ->with('success', 'Homepage content updated successfully.');
    }
}
