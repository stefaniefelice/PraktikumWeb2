<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Cache;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $projects = Project::with('category')
            ->when($request->search, fn ($q, $s) =>
                $q->where(fn ($w) => $w->where('title', 'like', "%{$s}%")
                    ->orWhere('short_description', 'like', "%{$s}%")))
            ->when($request->status, fn ($q, $st) => $q->where('status', $st))
            ->latest()
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('posts.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('posts.projects.create', [
            'categories' => Category::orderBy('name')->get(),
            'technologies' => Technology::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255|unique:projects,title',
            'short_description' => 'nullable|max:255',
            'description' => 'required',
            'tech_stack' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:draft,published',
            'project_date' => 'nullable|date',
            'project_url' => 'nullable|url|max:255',
            'repository_url' => 'nullable|url|max:255',
            'technologies' => 'nullable|array',
            'technologies.*' => 'exists:technologies,id',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp'
                . '|max:2048|dimensions:min_width=400,min_height=300',
            'is_featured' => 'sometimes|boolean',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('projects/thumbnails', 'public');
        }

        $technologyIds = $validated['technologies'] ?? [];
        unset($validated['technologies']); // bukan kolom projects

        $project = Project::create($validated);
        $project->technologies()->attach($technologyIds);

        Cache::forget('portfolio.featured');

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil ditambahkan.');
    }

    public function show(Project $project)
    {
        return redirect()->route('portfolio.show', $project);
    }

    public function edit(Project $project)
    {
        return view('posts.projects.edit', [
            'project' => $project->load('images', 'technologies'),
            'categories' => Category::orderBy('name')->get(),
            'technologies' => Technology::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Project $project)
    {
        $validated = $request->validate([
            'title' => ['required', 'max:255', Rule::unique('projects', 'title')->ignore($project->id)],
            'short_description' => 'nullable|max:255',
            'description' => 'required',
            'tech_stack' => 'required|max:255',
            'category_id' => 'required|exists:categories,id',
            'status' => 'required|in:draft,published',
            'project_date' => 'nullable|date',
            'project_url' => 'nullable|url|max:255',
            'repository_url' => 'nullable|url|max:255',
            'technologies' => 'nullable|array',
            'technologies.*' => 'exists:technologies,id',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png,webp'
                . '|max:2048|dimensions:min_width=400,min_height=300',
            'is_featured' => 'sometimes|boolean',
        ]);

        // slug dipertahankan supaya link lama tidak rusak; hanya diisi bila masih kosong
        if (empty($project->slug)) {
            $validated['slug'] = Str::slug($validated['title']);
        }
        $validated['is_featured'] = $request->boolean('is_featured');

        if ($request->hasFile('thumbnail')) {
            if ($project->thumbnail) {
                Storage::disk('public')->delete($project->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')
                ->store('projects/thumbnails', 'public');
        }

        $technologyIds = $validated['technologies'] ?? [];
        unset($validated['technologies']);

        $project->update($validated);
        $project->technologies()->sync($technologyIds);

        Cache::forget('portfolio.featured');

        return redirect()->route('projects.edit', $project)
            ->with('success', 'Project berhasil diperbarui.');
    }

    public function destroy(Project $project)
    {
        if ($project->thumbnail) {
            Storage::disk('public')->delete($project->thumbnail);
        }
        foreach ($project->images as $image) {
            Storage::disk('public')->delete($image->image);
        }

        $project->delete(); // baris project_images dan project_technology ikut
        
        Cache::forget('portfolio.featured');

        return redirect()->route('projects.index')
            ->with('success', 'Project dihapus.');
    }
}