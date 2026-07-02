<?php

namespace App\Http\Controllers;

use App\Services\FrontendService;
use App\Models\Faq;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __construct(
        private FrontendService $frontendService
    ) {}

    public function index()
    {
        $data = $this->frontendService->getHomepageData();
        return view('home', $data);
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function faq()
    {
        $faqs = Faq::active()->ordered()->get();
        return view('faq', compact('faqs'));
    }

    public function privacy()
    {
        return view('public.privacy');
    }

    public function terms()
    {
        return view('public.terms');
    }
}
