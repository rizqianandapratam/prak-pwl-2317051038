@props(['users'])

<div class="overflow-x-auto rounded-2xl shadow-lg border border-gray-100">
    <table class="min-w-full divide-y divide-gray-200">
        <!-- Header -->
        <thead class="bg-gradient-to-r from-indigo-600 to-blue-500 text-white">
            <tr>
                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">ID</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Nama</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">NPM</th>
                <th scope="col" class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider">Kelas</th>
                <th scope="col" class="px-6 py-3 text-center text-xs font-semibold uppercase tracking-wider">Aksi</th>
            </tr>
        </thead>

        <!-- Body -->
        <tbody class="bg-white divide-y divide-gray-100">
            @forelse ($users as $user)
                <tr class="hover:bg-blue-50 transition duration-200">
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">{{ $user->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $user->nama }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $user->nim }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $user->nama_kelas }}</td>

                    <!-- Tombol Aksi -->
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                        <div class="flex justify-center gap-2">
                            <!-- Tombol Edit -->
                            <a href="{{ route('user.edit', $user->id) }}"
                               class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1 rounded-md text-xs font-semibold transition">
                                Edit
                            </a>

                            <!-- Tombol Hapus -->
                            <form action="{{ route('user.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data ini?')" class="inline-block">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md text-xs font-semibold transition">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500 italic">
                        Tidak ada data pengguna.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
