<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Menampilkan daftar akun pengguna.
     */
    public function index()
    {
        // Mengambil semua user terbaru untuk ditampilkan pada tabel manajemen user.
        $users = User::latest()->get();

        return view('users.index', compact('users'));
    }

    /**
     * Menampilkan form tambah pengguna.
     */
    public function create()
    {
        return view('users.create');
    }

    /**
     * Menyimpan akun pengguna baru.
     */
    public function store(Request $request)
    {
        // Validasi input user baru, termasuk role dan konfirmasi password.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'staff', 'owner'])],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        // Password wajib di-hash agar tidak tersimpan sebagai teks asli di database.
        $validated['password'] = Hash::make($validated['password']);

        // Menyimpan user baru setelah data valid dan password sudah di-hash.
        User::create($validated);

        return redirect()->route('users.index')->with('success', 'User berhasil ditambahkan.');
    }

    /**
     * Mengarahkan detail pengguna kembali ke daftar user.
     */
    public function show(User $user)
    {
        return redirect()->route('users.index');
    }

    /**
     * Menampilkan form edit pengguna.
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * Memperbarui akun pengguna dan mengganti password jika diisi.
     */
    public function update(Request $request, User $user)
    {
        // Validasi update user, email unik tetapi mengabaikan user yang sedang diedit.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user)],
            'role' => ['required', Rule::in(['admin', 'staff', 'owner'])],
            'password' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        // Jika password diisi, password baru di-hash sebelum disimpan.
        if (! empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            // Jika password kosong, password lama tetap dipakai dan tidak diupdate.
            unset($validated['password']);
        }

        // Memperbarui data user setelah validasi selesai.
        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'User berhasil diperbarui.');
    }

    /**
     * Menghapus akun pengguna selain akun yang sedang login.
     */
    public function destroy(User $user)
    {
        // Logic hapus user: akun yang sedang login tidak boleh menghapus dirinya sendiri.
        if ($user->id === auth()->id()) {
            return back()->with('error', 'Akun yang sedang login tidak dapat dihapus.');
        }

        // User lain boleh dihapus oleh admin.
        $user->delete();

        return redirect()->route('users.index')->with('success', 'User berhasil dihapus.');
    }
}
