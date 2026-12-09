@extends('layouts.app')

@section('title', 'Daftar Kegiatan')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Daftar Kegiatan</h1>
            <p class="page-subtitle">Kelola kegiatan kampus yang memiliki buku tamu.</p>
        </div>

        <a href="{{ route('events.create') }}" class="btn btn-accent">
            <span>+</span> Tambah Kegiatan
        </a>
    </div>

    <div class="card">
        <div class="card-head">
            <div>
                <h2>Semua Kegiatan</h2>
                <p>{{ $events->count() }} kegiatan terdaftar</p>
            </div>
        </div>

        @if ($events->isEmpty())
            <div class="empty">
                <div class="empty-icon">
                    <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="17" rx="2"></rect>
                        <path d="M16 2v4M8 2v4M3 10h18"></path>
                    </svg>
                </div>
                <h3>Belum ada kegiatan</h3>
                <p>Tambahkan kegiatan terlebih dahulu agar buku tamu bisa digunakan.</p>
                <a href="{{ route('events.create') }}" class="btn btn-primary">Tambah Kegiatan Pertama</a>
            </div>
        @else
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Kegiatan</th>
                            <th>Tanggal</th>
                            <th>Penyelenggara</th>
                            <th>Status</th>
                            <th>Tamu</th>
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
                                <td>{{ $event->organizer }}</td>
                                <td>
                                    @if ($event->isActive())
                                        <span class="badge badge-active">Aktif</span>
                                    @else
                                        <span class="badge badge-done">Selesai</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('rekap.show', $event) }}" class="count-pill" title="Lihat rekap tamu">{{ $event->guests_count }}</a>
                                </td>
                                <td>
                                    <div class="actions">
                                        @if ($event->isActive())
                                            <a href="{{ route('guests.create', $event) }}" class="btn btn-primary btn-sm">Buku Tamu</a>
                                        @else
                                            <a href="{{ route('guests.create', $event) }}" class="btn btn-ghost btn-sm">Lihat Tamu</a>
                                        @endif

                                        <a href="{{ route('events.edit', $event) }}" class="btn btn-ghost btn-sm">Edit</a>

                                        <form action="{{ route('events.destroy', $event) }}" method="POST" onsubmit="return confirm('Hapus kegiatan ini? Semua data tamu terkait juga akan terhapus.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                        </form>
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
