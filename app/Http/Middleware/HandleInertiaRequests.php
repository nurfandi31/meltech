<?php

namespace App\Http\Middleware;

use App\Models\CompanyProfile;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    public function share(Request $request): array
    {
        $user = $request->user();

        return array_merge(parent::share($request), [
            'auth' => [
                'user' => $user ? [
                    'id' => $user->id,
                    'name' => $user->name,
                    'username' => $user->username,
                    'role' => $user->role,
                ] : null,
            ],
            'profile' => fn () => CompanyProfile::current(),
            'unreadMessages' => fn () => $user ? ContactMessage::where('is_read', false)->count() : 0,
            'flash' => [
                'success' => fn () => $request->session()->get('success'),
                'error' => fn () => $request->session()->get('error'),
            ],
            'app' => [
                'name' => config('app.name'),
                'year' => now()->year,
                'creator' => config('asta.creator'),
            ],
        ]);
    }
}
