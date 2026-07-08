<?php

namespace App\Http\Middleware;

use App\Helpers\MenuHelpers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Middleware;
use Modules\Device\Models\Device;
use Modules\Order\Models\Order;

class HandleInertiaRequests extends Middleware
{
    /**
     * The root template that's loaded on the first page visit.
     *
     * @see https://inertiajs.com/server-side-setup#root-template
     *
     * @var string
     */
    protected $rootView = 'app';

    /**
     * Determines the current asset version.
     *
     * @see https://inertiajs.com/asset-versioning
     */
    public function version(Request $request): ?string
    {
        return parent::version($request);
    }

    /**
     * Define the props that are shared by default.
     *
     * @see https://inertiajs.com/shared-data
     *
     * @return array<string, mixed>
     */
    public function share(Request $request): array
    {
        return array_merge(parent::share($request), [
            'auth' => Auth::user() ?? null,
            'ai_status' => Auth::check() ? Device::where('user_id', Auth::id())->where('ai', 1)->exists() : false,
            'ads_status' => Auth::check() ? (bool) Auth::user()->ads_active : true,
            'media_status' => Auth::check() ? (bool) Auth::user()->media_active : true,
            'has_device' => Auth::check() ? Device::where('user_id', Auth::id())->exists() : false,
            'userMenus' => MenuHelpers::userMenu(),
            'is_official_subdomain' => $request->getHost() === 'official.aiwhat.in',
            'locale' => app()->getLocale(),
            'translations' => function () {
                $locale = app()->getLocale();
                $file = base_path("lang/$locale.json");
                if (file_exists($file)) {
                    return json_decode(file_get_contents($file), true);
                }
                return [];
            },
            'flash' => [
                'success' => session('success'),
                'error' => session('error'),
                'snap_token' => session('snap_token'),
            ],
            // Global stats untuk semua halaman - saldo selalu konsisten di sidebar
            'global_stats' => function () {
                if (!Auth::check()) {
                    return ['remaining_credit' => 0];
                }
                $user = Auth::user();
                return [
                    'remaining_credit' => (float) ($user->saldo ?? 0),
                ];
            },
        ]);
    }
}
