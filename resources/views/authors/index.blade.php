@extends('layouts.app')

@section('content')
    <div class="space-y-8">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">✍️ Daftar Penulis</h1>
                <p class="text-gray-500">Kelola semua data penulis yang terdaftar di sistem</p>
            </div>
            <a href="{{ route('authors.create') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                + Tambah Penulis
            </a>
        </div>

        {{-- Tabel --}}
        <div class="bg-white shadow-xl rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full border-collapse text-sm text-gray-700">
                <thead class="bg-blue-600 text-white text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-3 text-left">#</th>
                        <th class="px-5 py-3 text-left">Nama</th>
                        <th class="px-5 py-3 text-left">Biografi</th>
                        <th class="px-5 py-3 text-center w-36">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @forelse ($authors as $index => $author)
                        <tr class="hover:bg-blue-50 transition">
                            <td class="px-5 py-3">{{ $index + 1 }}</td>
                            <td class="px-5 py-3 font-medium text-gray-900">{{ $author->name }}</td>
                            <td class="px-5 py-3 text-gray-600">
                                {{ Str::limit($author->biography, 80) }}
                            </td>
                            <td class="px-5 py-3 text-center space-x-2">
                                <a href="{{ route('authors.edit', $author) }}"
                                    class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                                    ✏️ Edit
                                </a>
                                <form action="{{ route('authors.destroy', $author) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus penulis ini?')"
                                        class="inline-flex items-center text-red-600 hover:text-red-800 font-medium">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-6 text-gray-500">Belum ada data penulis 😢</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
