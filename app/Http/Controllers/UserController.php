<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\UserModel;

class UserController extends Controller
{
    /**
     * 🔹 Menampilkan daftar user
     */
    public function index()
    {
        $data = [
            'title' => 'List User',
            'users' => UserModel::with('kelas')->latest()->get(),
        ];

        return view('list_user', $data);
    }

    /**
     * 🔹 Menampilkan form tambah user
     */
    public function create()
    {
        $data = [
            'title' => 'Create User',
            'kelas' => Kelas::all(),
        ];

        return view('create_user', $data);
    }

    /**
     * 🔹 Menyimpan data user baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'npm' => 'required|numeric|unique:users,npm',
            'kelas_id' => 'required',
        ]);

        // Simpan data ke database
        UserModel::create([
            'nama' => $request->nama,
            'npm' => $request->npm,
            'kelas_id' => $request->kelas_id,
        ]);

        return redirect()
            ->route('list_user')
            ->with('success', '✅ Data pengguna berhasil ditambahkan!');
    }

    /**
     * 🔹 Menampilkan form edit user (pakai UUID)
     */
    public function edit($uuid)
    {
        $user = UserModel::where('uuid', $uuid)->firstOrFail();
        $kelas = Kelas::all();

        return view('edit_user', [
            'title' => 'Edit User',
            'user'  => $user,
            'kelas' => $kelas,
        ]);
    }

    /**
     * 🔹 Menyimpan hasil perubahan data user (pakai UUID)
     */
    public function update(Request $request, $uuid)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'npm' => 'required|numeric',
            'kelas_id' => 'required',
        ]);

        $user = UserModel::where('uuid', $uuid)->firstOrFail();

        $user->update([
            'nama' => $request->nama,
            'npm' => $request->npm,
            'kelas_id' => $request->kelas_id,
        ]);

        return redirect()
            ->route('list_user')
            ->with('success', '✏️ Data user berhasil diperbarui!');
    }

    /**
     * 🔹 Menghapus data user (pakai UUID)
     */
    public function destroy($uuid)
    {
        $user = UserModel::where('uuid', $uuid)->firstOrFail();
        $user->delete();

        return redirect()
            ->route('list_user')
            ->with('success', '🗑️ Data user berhasil dihapus!');
    }
}
