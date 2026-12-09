<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\CompanyProfile;
use App\Models\ContactMessage;
use App\Models\LegalDocument;
use App\Models\OrganizationMember;
use App\Models\Portfolio;
use App\Models\Product;
use App\Models\Project;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\User;
use App\Models\Video;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    public function index(): Response
    {
        $profile = CompanyProfile::current();

        $counts = [
            'products' => Product::count(),
            'active_products' => Product::where('is_active', true)->count(),
            'portfolio' => Portfolio::count(),
            'featured_portfolio' => Portfolio::where('is_featured', true)->count(),
            'projects' => Project::count(),
            'published_projects' => Project::published()->count(),
            'services' => Service::count(),
            'active_services' => Service::where('is_active', true)->count(),
            'testimonials' => Testimonial::count(),
            'active_testimonials' => Testimonial::where('is_active', true)->count(),
            'documents' => LegalDocument::count(),
            'users' => User::count(),
            'messages' => ContactMessage::count(),
            'unread' => ContactMessage::where('is_read', false)->count(),
            'videos' => Video::count(),
            'published_videos' => Video::published()->count(),
            'organization' => OrganizationMember::count(),
            'active_organization' => OrganizationMember::where('is_active', true)->count(),
        ];

        $profileReady = $profile
            && collect(['name', 'tagline', 'about', 'vision', 'mission', 'address', 'phone', 'email', 'logo', 'hero_image'])
                ->every(fn (string $field) => filled($profile->{$field}));

        $checks = [
            [
                'key' => 'profile',
                'label' => 'Profil perusahaan',
                'description' => 'Identitas, kontak, dan aset visual',
                'href' => '/admin/profil',
                'icon' => 'pi pi-building',
                'done' => $profileReady,
            ],
            [
                'key' => 'portfolio',
                'label' => 'Portofolio',
                'description' => 'Karya desain dan pelaksanaan',
                'href' => '/admin/portfolios',
                'icon' => 'pi pi-briefcase',
                'done' => $counts['portfolio'] > 0,
            ],
            [
                'key' => 'projects',
                'label' => 'Proyek',
                'description' => 'Proyek yang tampil di website',
                'href' => '/admin/projects',
                'icon' => 'pi pi-building',
                'done' => $counts['published_projects'] > 0,
            ],
            [
                'key' => 'products',
                'label' => 'Produk',
                'description' => 'Katalog produk dan merek',
                'href' => '/admin/products',
                'icon' => 'pi pi-box',
                'done' => $counts['active_products'] > 0,
            ],
            [
                'key' => 'services',
                'label' => 'Layanan',
                'description' => 'Layanan mekanikal elektrikal',
                'href' => '/admin/services',
                'icon' => 'pi pi-cog',
                'done' => $counts['active_services'] > 0,
            ],
            [
                'key' => 'testimonials',
                'label' => 'Testimoni',
                'description' => 'Bukti kepercayaan klien',
                'href' => '/admin/testimonials',
                'icon' => 'pi pi-comment',
                'done' => $counts['active_testimonials'] > 0,
            ],
            [
                'key' => 'documents',
                'label' => 'Legalitas',
                'description' => 'Dokumen legal perusahaan',
                'href' => '/admin/documents',
                'icon' => 'pi pi-verified',
                'done' => $counts['documents'] > 0,
            ],
            [
                'key' => 'organization',
                'label' => 'Struktur organisasi',
                'description' => 'Tim dan pembagian divisi',
                'href' => '/admin/organization',
                'icon' => 'pi pi-sitemap',
                'done' => $counts['active_organization'] > 0,
            ],
            [
                'key' => 'videos',
                'label' => 'Video dokumentasi',
                'description' => 'Media profil dan aktivitas',
                'href' => '/admin/videos',
                'icon' => 'pi pi-video',
                'done' => $counts['published_videos'] > 0,
            ],
        ];

        $done = collect($checks)->where('done', true)->count();

        return Inertia::render('Admin/Dashboard', [
            'counts' => $counts,
            'byCategory' => Category::withCount('portfolios')->orderBy('sort')->get(),
            'recentMessages' => ContactMessage::latest()->take(5)->get(),
            'recentProjects' => Project::published()->orderByDesc('id')->take(4)->get(),
            'health' => [
                'score' => round(($done / max(1, count($checks))) * 100),
                'done' => $done,
                'total' => count($checks),
                'checks' => $checks,
            ],
        ]);
    }
}
