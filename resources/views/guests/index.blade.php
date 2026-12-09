@extends('layouts.public')

@section('title', 'Daftar Kegiatan')

@section('content')
    <div class="public-intro">
        <span class="public-kicker">Buku Tamu Digital</span>
        <h1>Pilih kegiatan yang akan Anda hadiri</h1>
        <p>Isi buku tamu secara digital untuk kegiatan kampus yang sedang berlangsung.</p>
    </div>

    @if ($events->isEmpty())
        <div class="card">
            <div class="empty">
                <div class="empty-icon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="17" rx="2"></rect>
                        <path d="M16 2v4M8 2v4M3 10h18"></path>
                    </svg>
                </div>
                <h3>Belum ada kegiatan aktif</h3>
                <p>Buku tamu akan tersedia setelah panitia membuka kegiatan.</p>
            </div>
        </div>
    @else
        <div class="event-grid">
            @foreach ($events as $event)
                <article class="event-card">
                    <div class="event-card-top">
                        <span class="badge badge-active">Aktif</span>
                        <span class="count-pill">{{ $event->guests_count }} tamu</span>
                    </div>

                    <h3>{{ $event->name }}</h3>

                    <div class="event-card-meta">
                        <span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="17" rx="2"></rect>
                                <path d="M16 2v4M8 2v4M3 10h18"></path>
                            </svg>
                            {{ $event->date->translatedFormat('l, d F Y') }}
                        </span>
                        <span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 21s7-5.6 7-11a7 7 0 1 0-14 0c0 5.4 7 11 7 11z"></path>
                                <circle cx="12" cy="10" r="2.5"></circle>
                            </svg>
                            {{ $event->location }}
                        </span>
                        <span>
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M17 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                                <circle cx="9.5" cy="7" r="4"></circle>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"></path>
                            </svg>
                            {{ $event->organizer }}
                        </span>
                    </div>

                    <div class="event-card-actions">
                        <a href="{{ route('guests.create', $event) }}" class="btn btn-accent btn-sm">Isi Buku Tamu</a>
                    </div>
                </article>
            @endforeach
        </div>

        <p class="public-note">Hanya kegiatan berstatus aktif yang ditampilkan di halaman ini.</p>
    @endif
@endsection
