<form method="POST" action="{{ $action }}" class="admin-form" novalidate>
    @csrf
    @isset($account)
    @method('PUT')
    @endisset

    <div class="admin-field">
        <label for="username" class="admin-label">Username</label>
        <input type="text" id="username" name="username" class="admin-input"
            value="{{ old('username', $account->username ?? '') }}" maxlength="50" autocomplete="off" required
            @error('username') aria-invalid="true" aria-describedby="username-error" @enderror>
        @error('username')
        <p class="admin-error" id="username-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="admin-field">
        <label for="password" class="admin-label">Password</label>
        <div class="admin-password">
            <input type="password" id="password" name="password" class="admin-input" autocomplete="new-password"
                @isset($account) placeholder="Kosongkan jika tidak diubah" @else required @endisset
                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
            <button type="button" class="admin-password-toggle" data-password-toggle aria-controls="password" aria-pressed="false">Tampilkan</button>
        </div>
        @error('password')
        <p class="admin-error" id="password-error">{{ $message }}</p>
        @else
        <p class="admin-hint">Minimal 8 karakter.</p>
        @enderror
    </div>

    <div class="admin-field">
        <label for="role" class="admin-label">Role</label>
        <select id="role" name="role" class="admin-input admin-select" required
            @error('role') aria-invalid="true" aria-describedby="role-error" @enderror>
            @foreach($roles as $role)
            <option value="{{ $role->value }}" @selected(old('role', isset($account) ? $account->role->value : 'user') === $role->value)>{{ $role->label() }}</option>
            @endforeach
        </select>
        @error('role')
        <p class="admin-error" id="role-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="admin-form-actions">
        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="{{ route('admin.users.index') }}" class="btn admin-btn-outline">Batal</a>
    </div>
</form>
