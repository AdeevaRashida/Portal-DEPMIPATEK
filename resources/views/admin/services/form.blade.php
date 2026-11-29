<form method="POST" action="{{ $action }}" class="admin-form" novalidate>
    @csrf
    @isset($service)
    @method('PUT')
    @endisset

    <div class="admin-field">
        <label for="title" class="admin-label">Judul Layanan</label>
        <input type="text" id="title" name="title" class="admin-input"
            value="{{ old('title', $service->title ?? '') }}" maxlength="100" required
            @error('title') aria-invalid="true" aria-describedby="title-error" @enderror>
        @error('title')
        <p class="admin-error" id="title-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="admin-field">
        <label for="url" class="admin-label">URL</label>
        <input type="url" id="url" name="url" class="admin-input" placeholder="https://"
            value="{{ old('url', $service->url ?? '') }}" maxlength="2048" required
            @error('url') aria-invalid="true" aria-describedby="url-error" @enderror>
        @error('url')
        <p class="admin-error" id="url-error">{{ $message }}</p>
        @else
        <p class="admin-hint">Gunakan alamat lengkap, diawali http:// atau https://</p>
        @enderror
    </div>

    <div class="admin-form-actions">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.services.index') }}" class="btn admin-btn-outline">Batal</a>
    </div>
</form>
