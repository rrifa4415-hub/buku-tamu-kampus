<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Guest;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestbookTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_guestbook_lists_only_active_events(): void
    {
        Event::factory()->create(['name' => 'Seminar Aktif', 'status' => 'aktif']);
        Event::factory()->create(['name' => 'Kegiatan Selesai', 'status' => 'selesai']);

        $this->get(route('guests.index'))
            ->assertOk()
            ->assertSee('Seminar Aktif')
            ->assertDontSee('Kegiatan Selesai');
    }

    public function test_guestbook_form_is_displayed_for_active_event(): void
    {
        $event = Event::factory()->create(['status' => 'aktif']);

        $this->get(route('guests.create', $event))
            ->assertOk()
            ->assertSee($event->name)
            ->assertSee('Isi Buku Tamu')
            ->assertSee('Kirim Buku Tamu');
    }

    public function test_guest_can_submit_guestbook_for_active_event(): void
    {
        $event = Event::factory()->create(['status' => 'aktif']);

        $this->post(route('guests.store', $event), [
            'name' => 'Andi Rahmat',
            'identity_number' => '202101001',
            'institution' => 'UIN Alauddin',
            'category' => 'Mahasiswa',
            'phone' => '081234567890',
            'message' => 'Kegiatan sangat bermanfaat.',
        ])
            ->assertRedirect(route('guests.create', $event))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('guests', [
            'event_id' => $event->id,
            'name' => 'Andi Rahmat',
            'identity_number' => '202101001',
            'category' => 'Mahasiswa',
        ]);
    }

    public function test_guestbook_is_closed_for_finished_event(): void
    {
        $event = Event::factory()->create(['status' => 'selesai']);

        $this->get(route('guests.create', $event))
            ->assertOk()
            ->assertSee('Buku tamu sudah ditutup');

        $this->post(route('guests.store', $event), [
            'name' => 'Tamu Terlambat',
            'identity_number' => 'UMUM-999',
            'institution' => 'Masyarakat Umum',
            'category' => 'Umum',
            'phone' => '081234567891',
        ])
            ->assertRedirect(route('guests.create', $event))
            ->assertSessionHas('error');

        $this->assertDatabaseCount('guests', 0);
    }

    public function test_guestbook_requires_valid_data(): void
    {
        $event = Event::factory()->create(['status' => 'aktif']);

        $this->post(route('guests.store', $event), [
            'name' => '',
            'identity_number' => '',
            'institution' => '',
            'category' => 'Tidak Ada',
            'phone' => 'abc',
        ])->assertSessionHasErrors(['name', 'identity_number', 'institution', 'category', 'phone']);

        $this->assertDatabaseCount('guests', 0);
    }

    public function test_identity_number_cannot_be_used_twice_in_the_same_event(): void
    {
        $event = Event::factory()->create(['status' => 'aktif']);

        Guest::factory()->create([
            'event_id' => $event->id,
            'identity_number' => '202101001',
        ]);

        $this->post(route('guests.store', $event), [
            'name' => 'Andi Kedua',
            'identity_number' => '202101001',
            'institution' => 'UIN Alauddin',
            'category' => 'Mahasiswa',
            'phone' => '081234567892',
        ])->assertSessionHasErrors('identity_number');

        $this->assertDatabaseCount('guests', 1);
    }
}
