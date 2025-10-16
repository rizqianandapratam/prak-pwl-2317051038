@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-10">
    {{-- 🔹 Alert sukses/error --}}
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Berhasil!</strong>
            <span class="block sm:inline">{{ session('success') }}</span>
            <button type="button" class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove();">
                ✖️
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
            <strong class="font-bold">Gagal!</strong>
            <span class="block sm:inline">{{ session('error') }}</span>
            <button type="button" class="absolute top-0 bottom-0 right-0 px-4 py-3" onclick="this.parentElement.remove();">
                ✖️
            </button>
        </div>
    @endif

    {{-- 🔹 Container utama --}}
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-blue-500 p-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div>
                <h1 class="text-2xl font-bold text-white">Daftar Pengguna</h1>
                <p class="text-indigo-100 text-sm mt-1">Lihat, edit, dan hapus data mahasiswa yang sudah terdaftar dalam sistem.</p>
            </div>
            <a href="{{ route('user.create') }}" 
               class="bg-white text-indigo-700 hover:bg-indigo-100 font-semibold py-2 px-5 rounded-lg shadow-md transition duration-300">
                + Tambah User
            </a>
        </div>

        <!-- Tabel Data -->
        <div class="p-6 bg-gray-50 overflow-x-auto">
            <table class="min-w-full border border-gray-200 rounded-lg bg-white">
                <thead class="bg-indigo-600 text-white">
                    <tr>
                        <th class="py-3 px-6 text-left">Nama</th>
                        <th class="py-3 px-6 text-left">Email</th>
                        <th class="py-3 px-6 text-left">Kelas</th>
                        <th class="py-3 px-6 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                    <tr class="border-b hover:bg-gray-50 transition">
                        <td class="py-3 px-6">{{ $user->nama }}</td>
                        <td class="py-3 px-6">{{ $user->email }}</td>
                        <td class="py-3 px-6">{{ $user->kelas->nama_kelas ?? '-' }}</td>
                        <td class="py-3 px-6 text-center flex justify-center gap-2">
                            <!-- Tombol Edit -->
                            <a href="{{ route('user.edit', $user->uuid) }}" 
                               class="bg-yellow-400 hover:bg-yellow-500 text-white px-4 py-1.5 rounded-lg text-sm font-medium transition duration-200 shadow">
                                <i class="bi bi-pencil-square"></i> Edit
                            </a>

                            <!-- Tombol Hapus -->
                            <form action="{{ route('user.destroy', $user->uuid) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-500 hover:bg-red-600 text-white px-4 py-1.5 rounded-lg text-sm font-medium transition duration-200 shadow">
                                    <i class="bi bi-trash3"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-gray-500">Belum ada data pengguna.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- 🔹 Tambahkan Bootstrap Icons --}}
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

{{-- 🔹 Tambahkan efek hover tombol --}}
<style>
    .btn:hover, a:hover, button:hover {
        transform: scale(1.05);
        transition: 0.2s;
    }
    .table-hover tbody tr:hover {
        background-color: #f0f8ff;
    }
</style>
@endsection
