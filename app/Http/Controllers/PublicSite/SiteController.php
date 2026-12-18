<?php

namespace App\Http\Controllers\PublicSite;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        return view('public.home');
    }

    public function about(): View
    {
        return view('public.about-us');
    }

    public function team(): View
    {
        return view('public.our-team');
    }

    public function expertise(): View
    {
        return view('public.our-expertise');
    }

    public function gallery(): View
    {
        $images = Gallery::where('status', 'Live')
            ->latest('id')
            ->get();

        return view('public.gallery', compact('images'));
    }

    public function careers(): View
    {
        return view('public.careers');
    }

    public function privacy(): View
    {
        return view('public.privacy-policy');
    }

    public function terms(): View
    {
        return view('public.terms');
    }
}
