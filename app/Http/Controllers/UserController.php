<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Menampilkan daftar akun Admin dan Operator
    public function index()
    {
        $users = User::latest()->get();

        return view('users.index', compact('users'));
    }

    // Menampilkan form tambah akun
    public function create()
    {
        return view('users.create');
    }

    // Menyimpan akun baru
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'role' => ['required', Rule::in(['admin', 'operator'])],
        ]);

        User::create($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun berhasil ditambahkan.');
    }

    // Menampilkan form edit akun
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // Memperbarui akun
    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:8|confirmed',
            'role' => ['required', Rule::in(['admin', 'operator'])],
        ]);

        // Jika password kosong, gunakan password lama
        if (empty($data['password'])) {
            unset($data['password']);
        }

        // Mengambil akun yang sedang login
        $currentUser = $request->user();

        // Mencegah Admin mengubah role akunnya sendiri
        if ($currentUser && $user->id == $currentUser->id) {
            $data['role'] = $user->role;
        }

        $user->update($data);

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun berhasil diperbarui.');
    }

    // Menghapus akun
    public function destroy(Request $request, User $user)
    {
        // Mengambil akun yang sedang login
        $currentUser = $request->user();

        // Mencegah penghapusan akun sendiri
        if ($currentUser && $user->id == $currentUser->id) {
            return redirect()
                ->route('users.index')
                ->with('error', 'Kamu tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()
            ->route('users.index')
            ->with('success', 'Akun berhasil dihapus.');
    }
}
