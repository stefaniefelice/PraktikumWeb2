<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectUjiSeeder extends Seeder
{
    public function run(): void
    {
        $tech = Technology::pluck('id', 'name');

        $data = [
            ['Laravel Blog', 'Web', 'published', '2026-01-15', ['Laravel', 'MySQL', 'Bootstrap']],
            ['Toko Online Sederhana', 'Web', 'published', '2026-02-10', ['PHP', 'MySQL']],
            ['Aplikasi Catatan Harian', 'Mobile', 'published', '2026-03-05', ['JavaScript']],
            ['Sistem Absensi Kampus', 'Web', 'published', '2026-03-20', ['Laravel', 'MySQL']],
            ['Kalkulator Keuangan', 'Desktop', 'published', '2026-04-01', ['PHP']],
            ['Portal Berita Mini', 'Web', 'published', '2026-04-18', ['Laravel', 'Bootstrap']],
            ['Aplikasi Kasir', 'Desktop', 'published', '2026-05-02', ['PHP', 'MySQL']],
            ['Game Tebak Angka', 'Mobile', 'published', '2026-05-25', ['JavaScript']],
            ['Dashboard Penjualan', 'Web', 'published', '2026-06-12', ['Laravel', 'MySQL', 'Bootstrap']],
            ['Landing Page Kopi', 'Web', 'published', '2026-07-07', ['Bootstrap', 'JavaScript']],
            ['Aplikasi Rahasia', 'Web', 'draft', '2026-08-01', ['Laravel']],
            ['Project Eksperimen', 'Mobile', 'draft', '2026-08-15', ['JavaScript']],
        ];

        foreach ($data as [$title, $categoryName, $status, $date, $techNames]) {
            $category = Category::firstOrCreate(
                ['name' => $categoryName],
                ['slug' => Str::slug($categoryName)]
            );

            $project = Project::firstOrCreate(
                ['title' => $title],
                [
                    'slug' => Str::slug($title),
                    'short_description' => 'Ringkasan singkat ' . $title . '.',
                    'description' => 'Deskripsi lengkap untuk ' . $title . '.',
                    'tech_stack' => implode(', ', $techNames),
                    'category_id' => $category->id,
                    'status' => $status,
                    'project_date' => $date,
                    'is_featured' => false,
                ]
            );

            $ids = collect($techNames)->map(fn ($n) => $tech[$n] ?? null)->filter()->all();
            $project->technologies()->syncWithoutDetaching($ids);
        }
    }
}