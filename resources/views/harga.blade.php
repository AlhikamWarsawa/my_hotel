@extends('layout')

@section('title', 'Daftar Harga')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <div class="text-center max-w-2xl mx-auto mb-10">
            <p class="text-sm text-gray-500">Daftar Harga</p>
            <h1 class="text-3xl font-semibold text-gray-900">Informasi Harga Kamar</h1>
            <p class="text-gray-600 mt-2">
                Harga menyesuaikan tipe kamar. Diskon 10% untuk pemesanan lebih dari 3 malam,
                dan tambahan Rp80.000 jika memilih sarapan.
            </p>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($rooms as $room)
                <div class="bg-white border border-gray-200 rounded-lg p-6 hover:shadow-md transition">
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-lg font-semibold text-gray-900">{{ $room['name'] }}</h2>
                        <span class="text-sm font-medium text-blue-700">
                        Rp {{ number_format($room['price'], 0, ',', '.') }}/malam
                    </span>
                    </div>

                    <p class="text-gray-600 text-sm mb-4">{{ $room['description'] }}</p>

                    <ul class="space-y-2 text-sm text-gray-700">
                        <li class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-blue-600 inline-block"></span>
                            Diskon 10% untuk lebih dari 3 malam
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-blue-600 inline-block"></span>
                            Sarapan opsional + Rp80.000
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-blue-600 inline-block"></span>
                            Harga otomatis terisi di formulir
                        </li>
                    </ul>
                </div>
            @endforeach
        </div>

        <div class="mt-10 text-center">
            <a href="{{ route('pesan') }}"
               class="px-5 py-3 rounded-md bg-blue-600 text-white font-medium hover:bg-blue-700 transition">
                Mulai Hitung Total
            </a>
        </div>

    </div>
@endsection
