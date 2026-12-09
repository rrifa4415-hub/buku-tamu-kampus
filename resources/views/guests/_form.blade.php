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
            <label for="name">Nama Lengkap <span>*</span></label>
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                placeholder="Contoh: Andi Rahmat"
                class="@error('name') input-error @enderror"
                required
            >
            @error('name')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="field">
            <label for="identity_number">NIM / NIP / ID <span>*</span></label>
            <input
                type="text"
                id="identity_number"
                name="identity_number"
                value="{{ old('identity_number') }}"
                placeholder="Contoh: 202101001"
                class="@error('identity_number') input-error @enderror"
                required
            >
            @error('identity_number')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="field">
            <label for="category">Kategori <span>*</span></label>
            <select id="category" name="category" class="@error('category') input-error @enderror" required>
                <option value="" disabled @selected(old('category') === null)>Pilih kategori</option>
                @foreach (\App\Models\Guest::CATEGORIES as $category)
                    <option value="{{ $category }}" @selected(old('category') === $category)>{{ $category }}</option>
                @endforeach
            </select>
            @error('category')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="field">
            <label for="institution">Instansi / Asal <span>*</span></label>
            <input
                type="text"
                id="institution"
                name="institution"
                value="{{ old('institution') }}"
                placeholder="Contoh: UIN Alauddin"
                class="@error('institution') input-error @enderror"
                required
            >
            @error('institution')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="field">
            <label for="phone">Nomor HP <span>*</span></label>
            <input
                type="tel"
                id="phone"
                name="phone"
                value="{{ old('phone') }}"
                placeholder="Contoh: 081234567890"
                class="@error('phone') input-error @enderror"
                required
            >
            @error('phone')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>

        <div class="field field-full">
            <label for="message">Pesan / Kesan</label>
            <textarea
                id="message"
                name="message"
                rows="4"
                maxlength="1000"
                placeholder="Tuliskan pesan atau kesan Anda tentang kegiatan ini (opsional)."
                class="@error('message') input-error @enderror"
            >{{ old('message') }}</textarea>
            <span class="hint">Opsional, maksimal 1000 karakter.</span>
            @error('message')
                <span class="error">{{ $message }}</span>
            @enderror
        </div>
    </div>
</div>
