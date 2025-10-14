@extends('layouts.app')

@section('content')
    <div class="max-w-2xl mx-auto bg-white shadow-lg rounded-xl p-8 mt-6">
        <h1 class="text-3xl font-bold mb-6 text-gray-800 border-b pb-3">Tambah Kategori</h1>

        <form action="{{ route('genres.store') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-sm font-semibold mb-1 text-gray-700">Nama Kategori</label>
                <input type="text" name="name" placeholder="Masukkan nama kategori"
                    class="w-full border-2 border-gray-300 rounded-lg p-3 focus:border-blue-500 focus:ring focus:ring-blue-100"
                    required>
            </div>

            <div>
                <label class="block text-sm font-semibold mb-1 text-gray-700">Deskripsi</label>
                <textarea name="description" rows="4" placeholder="Tulis deskripsi kategori (opsional)"
                    class="w-full border-2 border-gray-300 rounded-lg p-3 focus:border-blue-500 focus:ring focus:ring-blue-100"></textarea>
            </div>

            <div class="flex justify-end space-x-3 border-t pt-4">
                <a href="{{ route('genres.index') }}"
                    class="px-5 py-2.5 bg-gray-200 rounded-lg text-gray-700 hover:bg-gray-300">Batal</a>
                <button type="submit"
                    class="px-5 py-2.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700">Simpan</button>
            </div>
        </form>
    </div>
@endsection
