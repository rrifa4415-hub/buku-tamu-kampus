@extends('layouts.app')

@section('title', 'Edit Kegiatan')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Edit Kegiatan</h1>
            <p class="page-subtitle">Perbarui informasi kegiatan &ldquo;{{ $event->name }}&rdquo;.</p>
        </div>

        <a href="{{ route('events.index') }}" class="btn btn-ghost">&larr; Kembali</a>
    </div>

    <div class="card form-card">
        <form action="{{ route('events.update', $event) }}" method="POST">
            @csrf
            @method('PUT')
            @include('events._form')

            <div class="form-actions">
                <a href="{{ route('events.index') }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-accent">Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
