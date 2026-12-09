<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\ContactMessage;
use App\Models\LegalDocument;
use App\Models\OrganizationMember;
use App\Models\Portfolio;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class PageController extends Controller
{
    public function about(): Response
    {
        return Inertia::render('About', [
            'services' => Service::active()->orderBy('sort')->get(),
            'categories' => Category::withCount('portfolios')->orderBy('sort')->get(),
            'documents' => LegalDocument::orderBy('sort')->get(),
            'organization' => OrganizationMember::active()->orderBy('tier')->orderBy('sort')->get(),
        ]);
    }

    public function services(): Response
    {
        return Inertia::render('Services', [
            'services' => Service::active()->with('items')->orderBy('sort')->get(),
        ]);
    }

    public function portfolio(Request $request): Response
    {
        $categories = Category::withCount('portfolios')->orderBy('sort')->get();
        $active = $request->query('kategori');
        $search = $request->query('q');

        $portfolios = Portfolio::query()
            ->with('category')
            ->when($active, fn ($query) => $query->whereHas('category', fn ($q) => $q->where('slug', $active)))
            ->when($search, fn ($query) => $query->where('title', 'like', '%'.$search.'%'))
            ->orderBy('sort')
            ->paginate(12)
            ->withQueryString();

        return Inertia::render('Portfolio', [
            'categories' => $categories,
            'portfolios' => $portfolios,
            'filters' => ['kategori' => $active, 'q' => $search],
        ]);
    }

    public function testimonials(): Response
    {
        return Inertia::render('Testimonials', [
            'testimonials' => Testimonial::active()->orderBy('sort')->get(),
        ]);
    }

    public function legalitas(): Response
    {
        return Inertia::render('Legalitas', [
            'documents' => LegalDocument::orderBy('sort')->get(),
        ]);
    }

    public function contact(): Response
    {
        return Inertia::render('Contact', [
            'profile' => CompanyProfile::current(),
        ]);
    }

    public function contactStore(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:50'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::create($data);

        return back()->with('success', 'Terima kasih! Pesan Anda sudah kami terima dan akan segera ditindaklanjuti.');
    }
}
