<?php

namespace Tests\Feature;

use App\Jobs\SendContactNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Queue::fake(); // job tidak benar-benar jalan (menghindari sleep(3))
    }

    private function validData(): array
    {
        return [
            'name'    => 'Pengunjung Uji',
            'email'   => 'uji@example.com',
            'message' => 'Halo, ini pesan uji dari Feature Test.',
        ];
    }

    public function test_valid_contact_is_saved_and_job_is_dispatched(): void
    {
        $this->post('/contact', $this->validData())->assertRedirect();

        $this->assertDatabaseHas('contacts', ['email' => 'uji@example.com']);
        Queue::assertPushed(SendContactNotification::class);
    }

    public function test_invalid_contact_is_rejected(): void
    {
        $this->post('/contact', ['name' => '', 'email' => 'bukan-email'])
            ->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertDatabaseCount('contacts', 0);
    }

    public function test_fourth_contact_in_one_minute_gets_429(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $this->post('/contact', $this->validData())->assertRedirect();
        }

        $this->post('/contact', $this->validData())->assertStatus(429);
    }
}