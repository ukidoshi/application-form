<?php

namespace Tests\Feature;

use App\Models\Application;
use App\Models\Service;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_page_is_successful(): void
    {
        $this->get(route('applications.index'))
            ->assertOk()
            ->assertSee('Услуги');
    }

    public function test_create_page_requires_service_id(): void
    {
        $service = Service::create([
            'name' => 'Test service',
            'desc' => 'Test description',
        ]);

        $this->get(route('applications.create', ['service_id' => $service->id]))
            ->assertOk()
            ->assertSee('Подать заявку')
            ->assertSee('Test service');
    }

    public function test_create_page_fails_without_service_id(): void
    {
        $this->get(route('applications.create'))
            ->assertNotFound();
    }

    public function test_application_can_be_submitted(): void
    {
        $service = Service::create([
            'name' => 'Test service',
            'desc' => 'Test description',
        ]);

        $this->post(route('applications.store'), [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'message' => 'Hello world',
            'service_id' => $service->id,
        ])
            ->assertRedirect(route('applications.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('applications', [
            'name' => 'Jane Doe',
            'email' => 'jane@example.com',
            'message' => 'Hello world',
            'service_id' => $service->id,
        ]);
    }

    public function test_submitted_application_appears_on_list(): void
    {
        $service = Service::create([
            'name' => 'Test service',
            'desc' => 'Test description',
        ]);

        Application::create([
            'name' => 'John Smith',
            'email' => 'john@example.com',
            'message' => 'Test message',
            'service_id' => $service->id,
        ]);

        $this->get(route('applications.list'))
            ->assertOk()
            ->assertSee('Список заявок')
            ->assertSee('Test service')
            ->assertSee('John Smith')
            ->assertSee('john@example.com')
            ->assertSee('Test message');
    }
}
