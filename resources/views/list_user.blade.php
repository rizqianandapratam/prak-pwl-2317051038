@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto mt-10">
    <div class="bg-white rounded-2xl shadow-lg border border-gray-100 overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-indigo-600 to-blue-500 p-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div>
                <h1 class="text-2xl font-bold text-white">Daftar Pengguna</h1>
                <p class="text-indigo-100 text-sm mt-1">Lihat data mahasiswa yang sudah terdaftar dalam sistem.</p>
            </div>
            <a href="{{ route('user.create') }}" 
               class="bg-white text-indigo-700 hover:bg-indigo-100 font-semibold py-2 px-5 rounded-lg shadow-md transition duration-300">
                + Tambah User
            </a>
        </div>

        <!-- Isi Tabel -->
        <div class="p-6 bg-gray-50">
            <x-user-table :users="$users" />
        </div>
    </div>
</div>
@endsection
