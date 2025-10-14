@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto bg-white shadow-lg rounded-xl p-8 mt-6">
        <h1 class="text-3xl font-bold mb-6 text-gray-800 border-b pb-3">Edit Buku</h1>

        <form action="{{ route('books.update', $book->id) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            {{-- Judul --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Judul</label>
                <input type="text" name="title" value="{{ old('title', $book->title) }}"
                    class="w-full border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-100 rounded-lg p-3 text-gray-800 text-base"
                    placeholder="Masukkan judul buku..." required>
            </div>

            {{-- Penulis --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Penulis</label>
                <select name="author_id"
                    class="w-full border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-100 rounded-lg p-3 text-gray-800 text-base"
                    required>
                    <option value="">-- Pilih Penulis --</option>
                    @foreach ($authors as $author)
                        <option value="{{ $author->id }}" {{ $book->author_id == $author->id ? 'selected' : '' }}>
                            {{ $author->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Kategori --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Kategori</label>
                <select name="genre_id"
                    class="w-full border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-100 rounded-lg p-3 text-gray-800 text-base"
                    required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach ($genres as $genre)
                        <option value="{{ $genre->id }}" {{ $book->genre_id == $genre->id ? 'selected' : '' }}>
                            {{ $genre->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Tahun dan Harga --}}
            <div class="grid grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Tahun</label>
                    <input type="number" name="year_published" value="{{ old('year_published', $book->year_published) }}"
                        class="w-full border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-100 rounded-lg p-3 text-gray-800 text-base"
                        placeholder="contoh: 2020">
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Harga</label>
                    <input type="number" step="0.01" name="price" value="{{ old('price', $book->price) }}"
                        class="w-full border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-100 rounded-lg p-3 text-gray-800 text-base"
                        placeholder="contoh: 150000">
                </div>
            </div>

            {{-- Stok --}}
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Stok</label>
                <input type="number" name="stock" value="{{ old('stock', $book->stock) }}"
                    class="w-full border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-100 rounded-lg p-3 text-gray-800 text-base"
                    placeholder="contoh: 25">
            </div>

            {{-- Tombol --}}
            <div class="flex justify-end space-x-3 pt-4 border-t">
                <a href="{{ route('books.index') }}"
                    class="px-5 py-2.5 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300 font-medium transition">
                    Batal
                </a>
                <button type="submit"
                    class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 font-medium transition">
                    Update
                </button>
            </div>
        </form>
    </div>
@endsection
