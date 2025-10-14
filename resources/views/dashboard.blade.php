@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

    {{-- Empat card atas --}}
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white p-4 rounded-xl shadow-sm border">
            <h2 class="text-sm font-semibold text-gray-500">Transaksi Hari Ini</h2>
            <p class="text-3xl font-bold mt-2 text-gray-400">-</p>
            <p class="text-xs text-gray-400">Kasir aktif</p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow-sm border">
            <h2 class="text-sm font-semibold text-gray-500">Total Penjualan</h2>
            <p class="text-3xl font-bold mt-2 text-gray-400">-</p>
            <p class="text-xs text-gray-400">Sudah termasuk pajak dan biaya layanan</p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow-sm border">
            <h2 class="text-sm font-semibold text-gray-500">Produk Terlaris</h2>
            <p class="text-base font-bold mt-2 text-gray-400">-</p>
            <p class="text-xs text-gray-400">Terjual - item</p>
        </div>

        <div class="bg-white p-4 rounded-xl shadow-sm border">
            <h2 class="text-sm font-semibold text-gray-500">Keranjang Aktif</h2>
            <p class="text-3xl font-bold mt-2 text-gray-400">-</p>
            <p class="text-xs text-gray-400">Transaksi terakhir dalam antrian</p>
        </div>
    </div>

    {{-- Tren Penjualan & Produk Terlaris --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        {{-- Grafik Tren Penjualan --}}
        <div class="bg-white p-6 rounded-xl shadow-sm border md:col-span-2">
            <h2 class="text-sm font-semibold text-gray-600 mb-3">Tren Penjualan 7 Hari</h2>
            <div class="h-64 flex items-center justify-center text-gray-400">
                <span>Belum ada data</span>
            </div>
        </div>

        {{-- Produk Terlaris --}}
        <div class="bg-white p-6 rounded-xl shadow-sm border">
            <h2 class="text-sm font-semibold text-gray-600 mb-4">Produk Terlaris</h2>
            <div class="text-gray-400 text-center py-10">
                Belum ada data produk
            </div>
        </div>
    </div>
@endsection
