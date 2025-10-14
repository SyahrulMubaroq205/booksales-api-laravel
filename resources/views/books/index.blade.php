@extends('layouts.app')

@section('content')
    <div class="space-y-8">
        {{-- Header --}}
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-3xl font-bold text-gray-800">📚 Daftar Buku</h1>
                <p class="text-gray-500">Kelola semua data buku yang tersedia di sistem</p>
            </div>
            <a href="{{ route('books.create') }}"
                class="px-4 py-2 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                + Tambah Buku
            </a>
        </div>

        {{-- Table --}}
        <div class="bg-white shadow-xl rounded-xl border border-gray-200 overflow-hidden">
            <table class="w-full border-collapse text-sm text-gray-700">
                <thead class="bg-blue-600 text-white text-xs uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-3 text-left">#</th>
                        <th class="px-5 py-3 text-left">Judul</th>
                        <th class="px-5 py-3 text-left">Penulis</th>
                        <th class="px-5 py-3 text-left">Kategori</th>
                        <th class="px-5 py-3 text-center">Tahun</th>
                        <th class="px-5 py-3 text-right">Harga</th>
                        <th class="px-5 py-3 text-center">Stok</th>
                        <th class="px-5 py-3 text-center w-36">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">
                    @forelse ($books as $book)
                        <tr class="hover:bg-blue-50 transition">
                            <td class="px-5 py-3">{{ $loop->iteration }}</td>
                            <td class="px-5 py-3 font-medium text-gray-900">{{ $book->title }}</td>
                            <td class="px-5 py-3">{{ $book->author->name ?? '-' }}</td>
                            <td class="px-5 py-3">{{ $book->genre->name ?? '-' }}</td>
                            <td class="px-5 py-3 text-center">{{ $book->year_published ?? '-' }}</td>
                            <td class="px-5 py-3 text-right font-semibold">Rp{{ number_format($book->price ?? 0, 0, ',', '.') }}</td>
                            <td class="px-5 py-3 text-center">
                                @if ($book->stock > 10)
                                    <span class="px-3 py-1 rounded-full text-xs bg-green-100 text-green-700 font-semibold">
                                        {{ $book->stock }}
                                    </span>
                                @elseif ($book->stock > 0)
                                    <span class="px-3 py-1 rounded-full text-xs bg-yellow-100 text-yellow-700 font-semibold">
                                        {{ $book->stock }}
                                    </span>
                                @else
                                    <span class="px-3 py-1 rounded-full text-xs bg-red-100 text-red-700 font-semibold">
                                        Habis
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-center space-x-2">
                                <a href="{{ route('books.edit', $book) }}"
                                    class="inline-flex items-center text-blue-600 hover:text-blue-800 font-medium">
                                    ✏️ Edit
                                </a>
                                <form action="{{ route('books.destroy', $book) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus buku ini?')"
                                        class="inline-flex items-center text-red-600 hover:text-red-800 font-medium">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-6 text-gray-500">Belum ada data buku 😢</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
