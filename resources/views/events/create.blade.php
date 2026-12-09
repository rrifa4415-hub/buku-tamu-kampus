@extends('layouts.app')

@section('title', 'Tambah Kegiatan')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">Tambah Kegiatan</h1>
            <p class="page-subtitle">Lengkapi informasi dasar kegiatan yang akan dibuka buku tamunya.</p>
        </div>

        <a href="{{ route('events.index') }}" class="btn btn-ghost">&larr; Kembali</a>
    </div>

    <div class="card form-card">
        <form action="{{ route('events.store') }}" method="POST">
            @csrf
            @include('events._form')

            <div class="form-actions">
                <a href="{{ route('events.index') }}" class="btn btn-ghost">Batal</a>
                <button type="submit" class="btn btn-accent">Simpan Kegiatan</button>
            </div>
        </form>
    </div>
@endsection
