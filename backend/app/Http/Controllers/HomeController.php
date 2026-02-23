<?php

namespace App\Http\Controllers;

use App\Models\Tool;
use App\Models\Category;
use App\Models\Role;
use App\Services\AppCache;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    /** Кеш TTL в секунди (1 час). */
    private const CACHE_TTL = 3600;

    /** Кеш за инструменти в Dashboard (10 минути). */
    private const CACHE_TTL_TOOLS = 600;

    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $version = Cache::get(AppCache::KEY_HOME_TOOLS_VERSION, 0);
        $filtersHash = md5(json_encode([
            'search' => $request->input('search', ''),
            'category' => $request->input('category', ''),
            'role' => $request->input('role', ''),
        ]));
        $cacheKey = "home_tools_v{$version}_{$filtersHash}";

        $tools = Cache::remember($cacheKey, self::CACHE_TTL_TOOLS, function () use ($request) {
            $query = Tool::approved()
                ->select(['id', 'name', 'link', 'image', 'description', 'status', 'created_at'])
                ->with(['categories', 'roles', 'tags'])
                ->withAvg('comments', 'rating');

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('tags', fn ($q) => $q->where('tags.name', 'like', "%{$search}%"));
                });
            }
            if ($request->filled('category')) {
                $query->whereHas('categories', fn ($q) => $q->where('categories.id', $request->category));
            }
            if ($request->filled('role')) {
                $query->whereHas('roles', fn ($q) => $q->where('roles.id', $request->role));
            }

            return $query->orderBy('created_at', 'desc')->get();
        });

        $tools->each->makeHidden(['is_top_rated']);

        $categories = Cache::remember(AppCache::KEY_CATEGORIES, self::CACHE_TTL, fn () =>
            Category::orderBy('name')->get()
        );

        $categoryToolsCount = Cache::remember(AppCache::KEY_CATEGORIES_WITH_COUNT, self::CACHE_TTL_TOOLS, fn () =>
            Category::query()
                ->withCount(['tools' => fn ($q) => $q->where('status', 'approved')])
                ->orderBy('name')
                ->get()
                ->map(fn ($c) => ['name' => $c->name, 'count' => $c->tools_count])
                ->values()
                ->toArray()
        );

        $roles = Cache::remember(AppCache::KEY_ROLES, self::CACHE_TTL, fn () =>
            Role::orderBy('name')->get()
        );

        $stats = [
            'tools_count' => Cache::remember(AppCache::KEY_TOOLS_APPROVED_COUNT, self::CACHE_TTL, fn () =>
                Tool::approved()->count()
            ),
            'categories_count' => $categories->count(),
            'users_count' => Cache::remember(AppCache::KEY_USERS_COUNT, self::CACHE_TTL, fn () =>
                \App\Models\User::count()
            ),
        ];

        return view('home', compact('tools', 'categories', 'categoryToolsCount', 'roles', 'stats'));
    }
}
