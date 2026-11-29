<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', User::class);

        $search = trim((string) $request->query('q', ''));

        $users = User::query()
            ->when($search !== '', fn ($query) => $query->where('username', 'like', '%'.$search.'%'))
            ->orderBy('username')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', [
            'users' => $users,
            'search' => $search,
        ]);
    }

    public function create(Request $request): View
    {
        Gate::authorize('create', User::class);

        return view('admin.users.create', [
            'roles' => $request->user()->assignableRoles(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', User::class);

        $validated = $request->validate($this->rules($request), $this->messages());

        User::create($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(Request $request, User $user): View
    {
        Gate::authorize('update', $user);

        return view('admin.users.edit', [
            'account' => $user,
            'roles' => $request->user()->assignableRoles(),
        ]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        Gate::authorize('update', $user);

        $validated = $request->validate($this->rules($request, $user), $this->messages());

        $isDemotingLastSuperAdmin = $user->isSuperAdmin()
            && $validated['role'] !== UserRole::SuperAdmin->value
            && $this->isLastSuperAdmin();

        if ($isDemotingLastSuperAdmin) {
            return back()
                ->withInput()
                ->withErrors(['role' => 'Minimal harus ada satu superadmin.']);
        }

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        Gate::authorize('delete', $user);

        if ($user->isSuperAdmin() && $this->isLastSuperAdmin()) {
            return redirect()
                ->route('admin.users.index')
                ->with('error', 'Superadmin terakhir tidak bisa dihapus.');
        }

        $user->delete();

        return redirect()
            ->route('admin.users.index')
            ->with('status', 'Pengguna berhasil dihapus.');
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    private function rules(Request $request, ?User $user = null): array
    {
        $allowedRoles = array_map(
            fn (UserRole $role): string => $role->value,
            $request->user()->assignableRoles(),
        );

        return [
            'username' => [
                'required',
                'string',
                'max:50',
                'regex:/^[A-Za-z0-9._-]+$/',
                Rule::unique('users', 'username')->ignore($user),
            ],
            'password' => [$user === null ? 'required' : 'nullable', 'string', 'min:8'],
            'role' => ['required', Rule::in($allowedRoles)],
        ];
    }

    /**
     * @return array<string, string>
     */
    private function messages(): array
    {
        return [
            'username.required' => 'Username wajib diisi.',
            'username.unique' => 'Username sudah dipakai.',
            'username.max' => 'Username maksimal 50 karakter.',
            'username.regex' => 'Username hanya boleh berisi huruf, angka, titik, strip, dan garis bawah.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role tidak valid.',
        ];
    }

    private function isLastSuperAdmin(): bool
    {
        return User::where('role', UserRole::SuperAdmin->value)->count() <= 1;
    }
}
