@extends('layouts.app')

@section('title', 'Rekap & Statistik')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Rekap &amp; Statistik</h1>
            <p class="page-subtitle">Ringkasan kehadiran tamu untuk kebutuhan laporan kegiatan.</p>
        </div>

        <a href="{{ route('events.index') }}" class="btn btn-ghost">Kelola Kegiatan</a>
    </div>

    <div class="stat-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="3" y="4" width="18" height="17" rx="2"></rect>
                    <path d="M16 2v4M8 2v4M3 10h18"></path>
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $totalEvents }}</div>
                <div class="stat-label">Total Kegiatan</div>
            </div>
        </div>

        <div class="stat-card">
            <div class="stat-icon orange">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M12 2v20M2 12h20"></path>
                </svg>
            </div>
            <div>
                <div class="stat-value">{{ $activeEvents }}</div>
                <div class="stat-label">Kegiatan Aktif</div>
            </div>
        </div>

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
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h2>Rekap per Kegiatan</h2>
                <p>Klik &ldquo;Lihat Rekap&rdquo; untuk melihat rincian tamu.</p>
            </div>
        </div>

        @if ($events->isEmpty())
            <div class="empty">
                <h3>Belum ada data kegiatan</h3>
                <p>Tambahkan kegiatan dan buku tamu terlebih dahulu.</p>
                <a href="{{ route('events.create') }}" class="btn btn-primary">Tambah Kegiatan</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kegiatan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Rincian Kategori</th>
                            <th>Total</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($events as $event)
                            <tr>
                                <td>
                                    <span class="cell-title">{{ $event->name }}</span>
                                    <span class="cell-sub">{{ $event->location }}</span>
                                </td>
                                <td>{{ $event->date->format('d/m/Y') }}</td>
                                <td>
                                    @if ($event->isActive())
                                        <span class="badge badge-active">Aktif</span>
                                    @else
                                        <span class="badge badge-done">Selesai</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="breakdown">
                                        <span>Mhs <b>{{ $event->mahasiswa_count }}</b></span>
                                        <span>Dosen <b>{{ $event->dosen_count }}</b></span>
                                        <span>VIP <b>{{ $event->vip_count }}</b></span>
                                        <span>Umum <b>{{ $event->umum_count }}</b></span>
                                    </div>
                                </td>
                                <td><span class="count-pill">{{ $event->guests_count }}</span></td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('rekap.show', $event) }}" class="btn btn-primary btn-sm">Lihat Rekap</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
