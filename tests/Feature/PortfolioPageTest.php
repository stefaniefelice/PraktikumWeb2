<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class PortfolioPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_portfolio_page_lists_published_project(): void
    {
        Project::factory()->create(['title' => 'Project Terbit Uji']);

        $this->get('/portfolio')
            ->assertOk()
            ->assertSee('Project Terbit Uji');
    }

    public function test_project_detail_opens_by_slug(): void
    {
        $project = Project::factory()->create(['title' => 'Project Detail Uji']);

        $this->get('/portfolio/' . $project->slug)
            ->assertOk()
            ->assertSee('Project Detail Uji');
    }

    public function test_unknown_project_slug_returns_404(): void
    {
        $this->get('/portfolio/slug-yang-tidak-ada')->assertNotFound();
    }

    public function test_beranda_shows_featured_project_and_skill(): void
    {
        Project::factory()->create(['title' => 'Project Unggulan Uji', 'is_featured' => true]);
        Skill::factory()->create(['name' => 'Skill Uji']);

        $this->get('/beranda')
            ->assertOk()
            ->assertSee('Project Unggulan Uji')
            ->assertSee('Skill Uji');
    }

    public function test_beranda_stores_featured_projects_in_cache(): void
    {
        Project::factory()->create(['is_featured' => true]);

        $this->assertFalse(Cache::has('portfolio.featured'));

        $this->get('/beranda')->assertOk();

        $this->assertTrue(Cache::has('portfolio.featured'));
    }
}