@php
    $isEdit = isset($event);
    $dateValue = old('date', $isEdit ? $event->date->format('Y-m-d') : now()->format('Y-m-d'));
@endphp

<div class="form-body">
    @if ($errors->any())
        <div class="alert alert-error">
            <strong>Periksa kembali data berikut:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="form-grid">
        <div class="field field-full">
            <label for="name">Nama Kegiatan <span>*</span></label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $event->name ?? '') }}"
                placeholder="Contoh: Seminar Nasional Teknologi Informasi"
                class="@error('name') input-error @enderror"
                required
            >
            @error('name')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="field">
            <label for="date">Tanggal <span>*</span></label>
            <input
                type="date"
                id="date"
                name="date"
                value="{{ $dateValue }}"
                class="@error('date') input-error @enderror"
                required
            >
            @error('date')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="field">
            <label for="status">Status <span>*</span></label>
            <select id="status" name="status" class="@error('status') input-error @enderror" required>
                <option value="aktif" @selected(old('status', $event->status ?? 'aktif') === 'aktif')>Aktif</option>
                <option value="selesai" @selected(old('status', $event->status ?? '') === 'selesai')>Selesai</option>
            </select>
            <span class="hint">Aktif = masih berlangsung / akan datang, Selesai = sudah berakhir.</span>
            @error('status')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="field">
            <label for="location">Lokasi <span>*</span></label>
            <input
                type="text"
                id="location"
                name="location"
                value="{{ old('location', $event->location ?? '') }}"
                placeholder="Contoh: Aula Utama Kampus"
                class="@error('location') input-error @enderror"
                required
            >
            @error('location')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="field">
            <label for="organizer">Penyelenggara <span>*</span></label>
            <input
                type="text"
                id="organizer"
                name="organizer"
                value="{{ old('organizer', $event->organizer ?? '') }}"
                placeholder="Contoh: Himpunan Mahasiswa Teknologi Informasi"
                class="@error('organizer') input-error @enderror"
                required
            >
            @error('organizer')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>
