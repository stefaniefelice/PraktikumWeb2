<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Technology;
use Illuminate\Database\Seeder;

class PortfolioDataSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Web', 'Mobile', 'Desktop'] as $name) {
            Category::firstOrCreate(['name' => $name]);
        }

        foreach (['Laravel', 'MySQL', 'Bootstrap', 'PHP', 'JavaScript'] as $name) {
            Technology::firstOrCreate(['name' => $name]);
        }

        $skills = [
            'PHP'        => 85,
            'Laravel'    => 80,
            'MySQL'      => 75,
            'HTML & CSS' => 90,
            'JavaScript' => 60,
        ];

        foreach ($skills as $name => $level) {
            Skill::firstOrCreate(['name' => $name], ['level' => $level]);
        }

        Education::firstOrCreate(
            ['institution' => 'SMA Negeri 2 Jakarta', 'period' => '2022 - 2025'],
            ['major' => 'Jakarta']
        );
        Education::firstOrCreate(
            ['institution' => 'Universitas Gadjah Mada', 'period' => '2025 - sekarang'],
            ['major' => 'D-IV Teknologi Rekayasa Perangkat Lunak']
        );

        Experience::firstOrCreate(
            ['position' => 'Co-Fasilitator', 'company' => 'PIONIR GADJAH MADA 2026'],
            ['period' => '2026']
        );
        Experience::firstOrCreate(
            ['position' => 'Koordinator Acara', 'company' => 'PORSENIGAMA 2026'],
            ['period' => '2026']
        );

        // project lama (dari pertemuan sebelumnya) belum punya kategori
        $web = Category::where('name', 'Web')->first();
        Project::whereNull('category_id')->update(['category_id' => $web->id]);
    }
}