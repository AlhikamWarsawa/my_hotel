@extends('layout')

@section('title', 'Produk Kamar')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <div class="flex items-center justify-between mb-8">
            <div>
                <p class="text-sm text-gray-500">Katalog Kamar</p>
                <h1 class="text-3xl font-semibold text-gray-900">Pilihan Kamar</h1>
                <p class="text-gray-600 mt-1">
                    Daftar tipe kamar yang tersedia dengan fasilitas dan harga masing-masing.
                </p>
            </div>

            <a href="{{ route('pesan') }}"
               class="px-5 py-3 rounded-md bg-blue-600 text-white font-medium hover:bg-blue-700 transition">
                Pesan Sekarang
            </a>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach ($rooms as $room)
                <div class="bg-white border border-gray-200 rounded-lg overflow-hidden hover:shadow-md transition">
                    <img src="{{ $room['image'] }}" alt="{{ $room['name'] }}" class="w-full h-44 object-cover">

                    <div class="p-5 flex flex-col gap-4">
                        <div class="flex items-start justify-between">
                            <h2 class="text-lg font-semibold text-gray-900">{{ $room['name'] }}</h2>
                            <span class="text-sm font-medium text-blue-700">
                            Rp {{ number_format($room['price'], 0, ',', '.') }}
                        </span>
                        </div>

                        <p class="text-gray-600 text-sm leading-relaxed">{{ $room['description'] }}</p>

                        <div class="flex flex-wrap gap-2">
                            @foreach ($room['perks'] as $perk)
                                <span class="text-xs px-3 py-1 rounded-md bg-gray-100 text-gray-700">
                                {{ $perk }}
                            </span>
                            @endforeach
                        </div>

                        <a href="{{ route('pesan') }}"
                           class="text-blue-600 text-sm font-medium hover:underline">
                            Pesan tipe {{ $room['name'] }}
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
@endsection
