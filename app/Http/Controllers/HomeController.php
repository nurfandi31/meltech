<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\Portfolio;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\Video;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(): Response
    {
        $profile = CompanyProfile::current();
        $foundedYear = $profile?->founded_year ? (int) $profile->founded_year : 2002;

        return Inertia::render('Home', [
            'services' => Service::active()->with('items')->orderBy('sort')->get(),
            'products' => Product::active()->orderBy('sort')->take(4)->get(),
            'categories' => Category::withCount('portfolios')->orderBy('sort')->get(),
            'portfolios' => Portfolio::with('category')->orderBy('sort')->take(12)->get(),
            'featuredPortfolios' => Portfolio::featured()->with('category')->orderBy('sort')->take(6)->get(),
            'projects' => Project::published()->orderBy('sort')->take(3)->get(),
            'testimonials' => Testimonial::active()->orderBy('sort')->get(),
            'videos' => Video::published()->orderBy('sort')->orderBy('id')->get(),
            'stats' => [
                'years' => max(0, now()->year - $foundedYear),
                'projects' => Project::published()->count(),
                'portfolios' => Portfolio::count(),
                'products' => Product::active()->count(),
                'services' => Service::active()->count(),
            ],
        ]);
    }
}
