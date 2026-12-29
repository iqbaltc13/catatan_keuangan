<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Support\TableQuery;



class UserController extends Controller
{
    private const SORT = [
        'name'    => 'lower(users.name)',
        'email'   => 'lower(users.email)',
        'role'    => 'users.role',
        'status'  => 'users.is_active',
        'created' => 'users.created_at',
    ];

    public function index(Request $request)
    {
        $query = User::query()
            ->when($request->search, fn ($q, $s) => $q->where(fn ($w) => $w
                ->where('name', 'ilike', "%{$s}%")->orWhere('email', 'ilike', "%{$s}%")));

        $users = TableQuery::sort($query, $request, self::SORT, 'name', 'asc', 'users.id asc')
            ->paginate(TableQuery::perPage($request))
            ->withQueryString();

        return view('users.index', ['users' => $users, 'search' => $request->search]);
    }

    public function create()
    {
        return view('users.form', ['user' => null]);
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data['is_active'] = $request->boolean('is_active');

        User::create($data);
        return redirect()->route('users')->with('success', 'User berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        return view('users.form', ['user' => User::findOrFail($id)]);
    }

    public function update(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validate($this->rules($user), $this->messages());
        $data['is_active'] = $request->boolean('is_active');

        if ($error = $this->guard($user, $data['role'], $data['is_active'])) {
            return back()->withInput()->withErrors(['role' => $error]);
        }

        if (empty($data['password'])) {
            unset($data['password']); // kosong = password tidak diubah
        }

        $user->update($data);
        return redirect()->route('users')->with('success', 'User berhasil diperbarui.');
    }

    public function destroy(Request $request, string $id)
    {
        $user = User::findOrFail($id);

        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'Anda tidak bisa menghapus akun sendiri.']);
        }
        if ($error = $this->guard($user, 'user', false)) {
            return back()->withErrors(['user' => $error]);
        }

        $user->delete(); // transaksi tetap ada, kolom user_id menjadi kosong
        return redirect()->route('users')->with('success', 'User berhasil dihapus.');
    }

    private function rules(?User $user = null): array
    {
        return [
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'role'     => ['required', Rule::in(['admin', 'user'])],
            'password' => [$user ? 'nullable' : 'required', 'string', 'min:8', 'confirmed'],
        ];
    }

    private function messages(): array
    {
        return [
            'password.confirmed' => 'Konfirmasi password tidak sama.',
            'password.min'       => 'Password minimal 8 karakter.',
        ];
    }

    /** Cegah kehilangan admin aktif terakhir dan menurunkan/menonaktifkan diri sendiri. */
    private function guard(User $user, string $newRole, bool $newActive): ?string
    {
        $losesAdmin = $user->isAdmin() && $user->is_active && ($newRole !== 'admin' || !$newActive);
        if (!$losesAdmin) {
            return null;
        }

        if ($user->id === auth()->id()) {
            return 'Anda tidak bisa menurunkan atau menonaktifkan akun sendiri.';
        }

        $otherAdmins = User::where('role', 'admin')->where('is_active', true)->where('id', '!=', $user->id)->exists();
        return $otherAdmins ? null : 'Harus ada minimal satu admin aktif.';
    }
}
