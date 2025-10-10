@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto mt-10">
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-blue-500 p-6">
            <h1 class="text-2xl font-bold text-white">Tambah Pengguna Baru</h1>
            <p class="text-indigo-100 text-sm mt-1">Isi data berikut untuk menambahkan mahasiswa baru ke sistem.</p>
        </div>

        <!-- Form -->
        <form action="{{ route('user.store') }}" method="POST" class="p-8 space-y-5">
            @csrf

            <!-- Nama -->
            <div>
                <label for="nama" class="block text-sm font-semibold text-gray-700 mb-2">Nama Mahasiswa</label>
                <input type="text" id="nama" name="nama" placeholder="Masukkan nama lengkap"
                       class="w-full border border-gray-300 rounded-lg px-4 py-2 text-gray-700 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 transition duration-200">
            </div>

            <!-- NPM -->
            <div>
                <label for="npm" class="block text-sm font-semibold text-gray-700 mb-2">NPM</label>
                <input type="text" id="npm" name="npm" placeholder="Masukkan NPM" 
       class="shadow-sm appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:ring-2 focus:ring-blue-500">

            </div>

            <!-- Kelas -->
            <div>
                <label for="kelas_id" class="block text-sm font-semibold text-gray-700 mb-2">Kelas</label>
                <select id="kelas_id" name="kelas_id"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 text-gray-700 focus:ring-2 focus:ring-indigo-400 focus:border-indigo-400 transition duration-200">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach ($kelas as $kelasItem)
                        <option value="{{ $kelasItem->id }}">{{ $kelasItem->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Tombol -->
            <div class="flex justify-end">
                <button type="submit"
                        class="bg-indigo-600 hover:bg-indigo-700 text-white font-semibold py-2 px-6 rounded-lg shadow-md transition duration-300">
                    Simpan Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
