<?php

namespace Tests\Feature;

use App\Models\Event;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EventCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_event_list_page_is_displayed(): void
    {
        $event = Event::factory()->create(['name' => 'Seminar Uji']);

        $this->get(route('events.index'))
            ->assertOk()
            ->assertSee('Seminar Uji')
            ->assertSee($event->organizer);
    }

    public function test_event_can_be_created(): void
    {
        $payload = [
            'name' => 'Seminar Kewirausahaan',
            'date' => '2026-12-20',
            'location' => 'Aula Kampus',
            'organizer' => 'BEM Kampus',
            'status' => 'aktif',
        ];

        $this->post(route('events.store'), $payload)
            ->assertRedirect(route('events.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('events', [
            'name' => 'Seminar Kewirausahaan',
            'status' => 'aktif',
        ]);
    }

    public function test_event_requires_valid_data(): void
    {
        $this->post(route('events.store'), [
            'name' => '',
            'date' => '',
            'location' => '',
            'organizer' => '',
            'status' => 'tidak-valid',
        ])->assertSessionHasErrors(['name', 'date', 'location', 'organizer', 'status']);

        $this->assertDatabaseCount('events', 0);
    }

    public function test_event_can_be_updated(): void
    {
        $event = Event::factory()->create([
            'name' => 'Nama Lama',
            'status' => 'aktif',
        ]);

        $this->put(route('events.update', $event), [
            'name' => 'Nama Baru',
            'date' => '2026-12-21',
            'location' => 'Gedung Baru',
            'organizer' => 'Panitia Baru',
            'status' => 'selesai',
        ])->assertRedirect(route('events.index'));

        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'name' => 'Nama Baru',
            'status' => 'selesai',
        ]);
    }

    public function test_event_can_be_deleted(): void
    {
        $event = Event::factory()->create();

        $this->delete(route('events.destroy', $event))
            ->assertRedirect(route('events.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('events', ['id' => $event->id]);
    }
}
