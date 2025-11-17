@extends('layout')

@section('title', 'Tentang Kami')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <div class="bg-white border border-gray-200 rounded-lg p-8 space-y-6">

            <p class="text-sm text-gray-500">Tentang Kami</p>

            <h1 class="text-3xl font-semibold text-gray-900">
                Tentang Aplikasi Pemesanan Kamar
            </h1>

            <p class="text-gray-700 leading-relaxed">
                Sistem ini dibuat menggunakan Laravel 12 dan TailwindCSS untuk mempermudah proses
                pemesanan kamar. Setiap data, mulai dari validasi, perhitungan harga, hingga penyimpanan,
                langsung tersimpan ke database MySQL agar pengelolaan berjalan lebih rapi dan mudah.
            </p>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="p-4 rounded-md bg-gray-50">
                    <h3 class="font-semibold text-gray-900 mb-2">Kemudahan Penggunaan</h3>
                    <p class="text-sm text-gray-700">
                        Tampilan sederhana, responsif, dan fokus pada informasi penting untuk memudahkan
                        pengguna saat melakukan pemesanan.
                    </p>
                </div>

                <div class="p-4 rounded-md bg-gray-50">
                    <h3 class="font-semibold text-gray-900 mb-2">Proses Lebih Efisien</h3>
                    <p class="text-sm text-gray-700">
                        Perhitungan otomatis, tabel data yang jelas, dan alur kerja yang ringkas membantu
                        pengelolaan reservasi lebih cepat.
                    </p>
                </div>
            </div>
        </div>

    </div>
@endsection
