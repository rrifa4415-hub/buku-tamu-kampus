@extends('layouts.public')

@section('title', 'Buku Tamu ' . $event->name)

@section('content')
    <a href="{{ route('guests.index') }}" class="public-back">&larr; Semua kegiatan</a>

    <section class="public-hero">
        <div class="public-hero-top">
            @if ($event->isActive())
                <span class="badge badge-active">Aktif</span>
            @else
                <span class="badge badge-done">Selesai</span>
            @endif
            <span class="public-hero-count">{{ $totalGuests }} tamu tercatat</span>
        </div>

        <h1>{{ $event->name }}</h1>

        <div class="event-meta">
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
    </section>

    <div class="guest-layout">
        <div>
            @if ($event->isActive())
                <div class="card guest-form-card">
                    <div class="card-head">
                        <div>
                            <h2>Isi Buku Tamu</h2>
                            <p>Lengkapi data di bawah ini dengan benar.</p>
                        </div>
                    </div>

                    <form action="{{ route('guests.store', $event) }}" method="POST">
                        @csrf
                        @include('guests._form')

                        <div class="form-actions">
                            <button type="submit" class="btn btn-accent">Kirim Buku Tamu</button>
                        </div>
                    </form>
                </div>
            @else
                <div class="notice">
                    <strong>Buku tamu sudah ditutup.</strong>
                    Kegiatan ini telah selesai, sehingga pengisian buku tamu tidak lagi dibuka.
                </div>
            @endif
        </div>

        <aside class="public-card recent-card">
            <div class="recent-head">
                <div>
                    <h2>Tamu Terbaru</h2>
                    <p>{{ $totalGuests }} orang sudah mengisi</p>
                </div>
            </div>

            @if ($recentGuests->isEmpty())
                <div class="recent-empty">
                    <p>Belum ada tamu yang mengisi. Jadilah yang pertama!</p>
                </div>
            @else
                <ul class="recent-list">
                    @foreach ($recentGuests as $guest)
                        <li class="recent-item">
                            <div class="avatar">{{ strtoupper(substr($guest->name, 0, 1)) }}</div>
                            <div>
                                <div class="recent-name">
                                    {{ $guest->name }}
                                    <span class="category-tag">{{ $guest->category }}</span>
                                </div>
                                <div class="recent-meta">{{ $guest->institution }}</div>
                                @if ($guest->message)
                                    <p class="recent-message">{{ $guest->message }}</p>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            @endif

            <p class="privacy-note">NIM/NIP dan nomor HP tidak ditampilkan ke publik.</p>
        </aside>
    </div>
@endsection
