<?php

namespace App\Http\Controllers;

use App\Models\{Category, Contact, Project, Skill, Technology};
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private array $cacheKeys = [
        'portfolio.featured',
        'portfolio.categories',
        'portfolio.skills',
        'portfolio.experiences',
        'portfolio.educations',
    ];

    public function index()
    {
        return view('posts.dashboard', [
            'totalProjects'     => Project::count(),
            'totalCategories'   => Category::count(),
            'totalTechnologies' => Technology::count(),
            'totalSkills'       => Skill::count(),
            'publishedProjects' => Project::where('status', 'published')->count(),
            'draftProjects'     => Project::where('status', 'draft')->count(),
            'totalMessages'     => Contact::count(),
            'unreadMessages'    => Contact::where('is_read', false)->count(),
            'topSkills'         => Skill::orderByDesc('level')->take(5)->get(),
            'categories'        => Category::withCount('projects')->get(),
            'latestProjects'    => Project::with('category')->latest()->take(5)->get(),
            'cacheStatus'       => collect($this->cacheKeys)
                                    ->mapWithKeys(fn ($key) => [$key => Cache::has($key)]),
            'pendingJobs'       => DB::table('jobs')->count(),
            'failedJobs'        => DB::table('failed_jobs')->count(),
        ]);
    }

    public function clearCache()
    {
        foreach ($this->cacheKeys as $key) {
            Cache::forget($key);
        }

        return back()->with('success', 'Cache portofolio dibersihkan.');
    }
}