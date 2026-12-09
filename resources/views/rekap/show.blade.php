@extends('layouts.app')

@section('title', 'Rekap ' . $event->name)

@section('content')
    <a href="{{ route('rekap.index') }}" class="public-back">&larr; Kembali ke rekap</a>

    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $event->name }}</h1>
            <p class="page-subtitle">
                {{ $event->date->translatedFormat('l, d F Y') }}
                &middot; {{ $event->location }}
                &middot; {{ $event->organizer }}
            </p>
            <div style="margin-top: 10px;">
                @if ($event->isActive())
                    <span class="badge badge-active">Aktif</span>
                @else
                    <span class="badge badge-done">Selesai</span>
                @endif
            </div>
        </div>

        <div class="page-actions">
            @if ($event->isActive())
                <a href="{{ route('guests.create', $event) }}" class="btn btn-ghost">Buka Buku Tamu</a>
            @endif
            <a href="{{ route('rekap.export', array_merge(['event' => $event], request()->only(['search', 'category']))) }}" class="btn btn-accent">
                Export CSV
            </a>
        </div>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-icon slate">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"></path>
                    <circle cx="9.5" cy="7" r="4"></circle>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"></path>
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $totalGuests }}</div>
                <div class="stat-label">Total Tamu</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon">
                <div class="stat-dot"></div>
            </div>
            <div>
                <div class="stat-value">{{ $counts['Mahasiswa'] ?? 0 }}</div>
                <div class="stat-label">Mahasiswa</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">
                <div class="stat-dot"></div>
            </div>
            <div>
                <div class="stat-value">{{ $counts['Dosen'] ?? 0 }}</div>
                <div class="stat-label">Dosen</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon violet">
                <div class="stat-dot"></div>
            </div>
            <div>
                <div class="stat-value">{{ $counts['Tamu VIP'] ?? 0 }}</div>
                <div class="stat-label">Tamu VIP</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon sky">
                <div class="stat-dot"></div>
            </div>
            <div>
                <div class="stat-value">{{ $counts['Umum'] ?? 0 }}</div>
                <div class="stat-label">Umum</div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h2>Daftar Tamu</h2>
                <p>Menampilkan {{ $guests->total() }} dari {{ $totalGuests }} tamu.</p>
            </div>
        </div>

        <form method="GET" action="{{ route('rekap.show', $event) }}" class="filter-bar">
            <div class="field">
                <label for="search">Cari tamu</label>
                <input
                    type="search"
                    id="search"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Nama, NIM/NIP, atau instansi"
                >
            </div>

            <div class="field">
                <label for="category">Kategori</label>
                <select id="category" name="category">
                    <option value="">Semua kategori</option>
                    @foreach (\App\Models\Guest::CATEGORIES as $item)
                        <option value="{{ $item }}" @selected($category === $item)>{{ $item }}</option>
                    @endforeach
                </select>
            </div>

            <div class="filter-actions">
                <button type="submit" class="btn btn-primary">Terapkan</button>
                @if ($search !== '' || $category)
                    <a href="{{ route('rekap.show', $event) }}" class="btn btn-ghost">Reset</a>
                @endif
            </div>
        </form>

        @if ($guests->isEmpty())
            <div class="empty">
                <h3>Tidak ada tamu yang cocok</h3>
                <p>Coba ubah kata kunci pencarian atau filter kategori.</p>
                <a href="{{ route('rekap.show', $event) }}" class="btn btn-ghost">Tampilkan Semua</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama</th>
                            <th>NIM/NIP</th>
                            <th>Instansi</th>
                            <th>Kategori</th>
                            <th>No HP</th>
                            <th>Pesan/Kesan</th>
                            <th>Waktu Isi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($guests as $guest)
                            <tr>
                                <td>{{ $guests->firstItem() + $loop->index }}</td>
                                <td><span class="cell-title">{{ $guest->name }}</span></td>
                                <td>{{ $guest->identity_number }}</td>
                                <td>{{ $guest->institution }}</td>
                                <td><span class="category-tag">{{ $guest->category }}</span></td>
                                <td>{{ $guest->phone }}</td>
                                <td class="message-cell">{{ $guest->message ?: '&mdash;' }}</td>
                                <td>{{ $guest->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{ $guests->links('pagination.simple') }}
        @endif
    </div>
@endsection
