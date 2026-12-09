<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Guest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecapTest extends TestCase
{
    use RefreshDatabase;

    public function test_recap_index_displays_event_summary(): void
    {
        $event = Event::factory()->create(['name' => 'Seminar Rekap']);
        Guest::factory()->count(3)->create(['event_id' => $event->id]);

        $this->get(route('rekap.index'))
            ->assertOk()
            ->assertSee('Rekap & Statistik')
            ->assertSee('Seminar Rekap')
            ->assertSee('Total Tamu');
    }

    public function test_recap_page_lists_guests_and_category_statistics(): void
    {
        $event = Event::factory()->create();

        Guest::factory()->create([
            'event_id' => $event->id,
            'name' => 'Andi Mahasiswa',
            'category' => 'Mahasiswa',
        ]);

        Guest::factory()->create([
            'event_id' => $event->id,
            'name' => 'Siti Dosen',
            'category' => 'Dosen',
        ]);

        $this->get(route('rekap.show', $event))
            ->assertOk()
            ->assertSee('Andi Mahasiswa')
            ->assertSee('Siti Dosen')
            ->assertSee('Total Tamu')
            ->assertSee('Mahasiswa')
            ->assertSee('Tamu VIP');
    }

    public function test_recap_can_be_filtered_by_category(): void
    {
        $event = Event::factory()->create();

        Guest::factory()->create([
            'event_id' => $event->id,
            'name' => 'Andi Mahasiswa',
            'category' => 'Mahasiswa',
        ]);

        Guest::factory()->create([
            'event_id' => $event->id,
            'name' => 'Siti Dosen',
            'category' => 'Dosen',
        ]);

        $this->get(route('rekap.show', ['event' => $event, 'category' => 'Mahasiswa']))
            ->assertOk()
            ->assertSee('Andi Mahasiswa')
            ->assertDontSee('Siti Dosen');
    }

    public function test_recap_can_be_searched_by_name(): void
    {
        $event = Event::factory()->create();

        Guest::factory()->create([
            'event_id' => $event->id,
            'name' => 'Andi Rahmat',
        ]);

        Guest::factory()->create([
            'event_id' => $event->id,
            'name' => 'Siti Aminah',
        ]);

        $this->get(route('rekap.show', ['event' => $event, 'search' => 'Rahmat']))
            ->assertOk()
            ->assertSee('Andi Rahmat')
            ->assertDontSee('Siti Aminah');
    }

    public function test_recap_can_be_exported_as_csv(): void
    {
        $event = Event::factory()->create(['name' => 'Seminar Export']);

        Guest::factory()->create([
            'event_id' => $event->id,
            'name' => 'Andi Export',
            'category' => 'Mahasiswa',
        ]);

        $response = $this->get(route('rekap.export', $event));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $response->assertDownload('rekap-tamu-seminar-export-'.$event->date->format('Ymd').'.csv');

        $csv = $response->streamedContent();

        $this->assertStringContainsString('Nama', $csv);
        $this->assertStringContainsString('Andi Export', $csv);
        $this->assertStringContainsString('Mahasiswa', $csv);
    }
}
