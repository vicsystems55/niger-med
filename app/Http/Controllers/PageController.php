<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $meta = [
            'title' => 'Prima Derma Center - Advanced Laser & Skin Treatments',
            'description' => 'Experience the most advanced laser and skin treatments at Prima Derma Center. We provide safe, effective solutions for all skin types, led by Dr. M.B. Danmallam.'
        ];

        return view('pages.home', compact('meta'));
    }

    public function about()
    {
        $meta = [
            'title' => 'About Us - Prima Derma Center',
            'description' => 'Learn about Prima Derma Center, our mission, values, and expert team led by Dr. M.B. Danmallam. Discover why we are leaders in dermatology and aesthetic medicine.'
        ];

        return view('pages.about', compact('meta'));
    }

    public function services()
    {
        $meta = [
            'title' => 'Our Services - Prima Derma Center',
            'description' => 'Explore our dermatology, laser, injectables, and aesthetic treatments. From acne care to anti-aging, we offer personalized solutions for healthy, beautiful skin.'
        ];

        return view('pages.services', compact('meta'));
    }

    public function contact()
    {
        $meta = [
            'title' => 'Contact Us - Prima Derma Center',
            'description' => 'Get in touch with Prima Derma Center in Abuja or Lagos for consultations, treatments, and product inquiries. Your journey to flawless skin starts here.'
        ];

        return view('pages.contact', compact('meta'));
    }
}
