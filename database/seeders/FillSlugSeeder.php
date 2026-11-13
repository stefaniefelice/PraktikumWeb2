<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class FillSlugSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([Category::class, Technology::class] as $model) {
            foreach ($model::whereNull('slug')->get() as $row) {
                $row->slug = Str::slug($row->name);
                $row->save();
            }
        }

        foreach (Project::whereNull('slug')->get() as $project) {
            $slug = Str::slug($project->title);

            if (Project::where('slug', $slug)->exists()) {
                $slug .= '-' . $project->id;
            }

            $project->slug = $slug;
            $project->save();
        }
    }
}