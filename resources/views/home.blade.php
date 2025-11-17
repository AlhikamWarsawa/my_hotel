@extends('layout')

@section('title', 'Beranda')

@section('content')
    <div class="bg-[#white] pb-16">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 pt-12">

            {{-- Hero --}}
            <div class="grid md:grid-cols-2 gap-10 items-center">
                <div class="space-y-5">
                    <p class="text-sm text-gray-600">Menginap dengan nyaman</p>

                    <h1 class="text-3xl sm:text-4xl font-bold text-gray-900 leading-tight">
                        Pengalaman menginap sederhana dengan pelayanan ramah.
                    </h1>

                    <p class="text-base text-gray-600">
                        Pilih kamar sesuai kebutuhan, lihat harga secara langsung, dan pesan dengan mudah.
                        Tampilan bersih dan informasi jelas tanpa ribet.
                    </p>

                    <div class="flex gap-4">
                        <a href="{{ route('pesan') }}"
                           class="px-5 py-3 rounded-md bg-blue-600 text-white font-medium hover:bg-blue-700 transition">
                            Pesan Kamar
                        </a>

                        <a href="{{ route('harga') }}"
                           class="px-5 py-3 rounded-md border border-gray-300 text-gray-700 font-medium hover:bg-gray-100 transition">
                            Lihat Harga
                        </a>
                    </div>

                    <div class="flex gap-6 text-sm text-gray-500 pt-1">
                        <span>24/7 layanan</span>
                        <span>Diskon durasi panjang</span>
                        <span>Sarapan opsional</span>
                    </div>
                </div>

                <div>
                    <div class="bg-white rounded-xl shadow overflow-hidden">
                        <iframe width="560" height="315"
                                src="https://www.youtube.com/embed/4WKRxEwQRVs?si=XzPAf_c9KwfJ55a4"
                                title="YouTube video player" frameborder="0"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen>
                        </iframe>
                        <div class="p-4">
                            <p class="text-xs text-gray-500">Hotel Tour Video</p>
                            <p class="text-lg font-semibold text-gray-800">The Hotel Showcase</p>
                        </div>
                    </div>

                </div>
            </div>

            {{-- Room List --}}
            <div class="mt-16">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <p class="text-sm text-gray-500 uppercase tracking-wide">Kamar tersedia</p>
                        <h2 class="text-xl font-semibold text-gray-900">Pilih tipe kamar</h2>
                    </div>

                    <a href="{{ route('produk') }}" class="text-blue-600 hover:underline text-sm font-medium">
                        Lihat semua
                    </a>
                </div>

                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @foreach ($rooms as $room)
                        <div
                            class="bg-white border border-gray-200 rounded-xl overflow-hidden hover:shadow-md transition">
                            <img src="{{ $room['image'] }}" alt="{{ $room['name'] }}" class="w-full h-44 object-cover">

                            <div class="p-4 space-y-3">
                                <div class="flex items-center justify-between">
                                    <h3 class="text-lg font-semibold text-gray-800">{{ $room['name'] }}</h3>
                                    <span class="text-sm font-medium text-blue-700">
                                    Rp {{ number_format($room['price'], 0, ',', '.') }}/malam
                                </span>
                                </div>

                                <p class="text-sm text-gray-600">{{ $room['description'] }}</p>

                                <div class="flex flex-wrap gap-2">
                                    @foreach ($room['perks'] as $perk)
                                        <span class="text-xs px-3 py-1 rounded-full bg-gray-100 text-gray-700">
                                        {{ $perk }}
                                    </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Recent Bookings --}}
            {{--            <div class="mt-16">--}}
            {{--                <div class="flex items-center justify-between mb-4">--}}
            {{--                    <div>--}}
            {{--                        <p class="text-sm text-gray-500 uppercase tracking-wide">Data terbaru</p>--}}
            {{--                        <h2 class="text-xl font-semibold text-gray-900">Booking terakhir</h2>--}}
            {{--                    </div>--}}

            {{--                    <a href="{{ route('hasil') }}" class="text-blue-600 hover:underline text-sm font-medium">--}}
            {{--                        Lihat tabel--}}
            {{--                    </a>--}}
            {{--                </div>--}}

            {{--                <div class="bg-white border border-gray-200 rounded-xl p-4">--}}
            {{--                    @if($recentBookings->isEmpty())--}}
            {{--                        <p class="text-sm text-gray-600">--}}
            {{--                            Belum ada data booking. Silakan melakukan pemesanan terlebih dahulu.--}}
            {{--                        </p>--}}
            {{--                    @else--}}
            {{--                        <div class="overflow-x-auto">--}}
            {{--                            <table class="min-w-full text-sm">--}}
            {{--                                <thead>--}}
            {{--                                <tr class="text-left text-gray-500 border-b">--}}
            {{--                                    <th class="py-3 pr-4">Nama</th>--}}
            {{--                                    <th class="py-3 pr-4">Kamar</th>--}}
            {{--                                    <th class="py-3 pr-4">Durasi</th>--}}
            {{--                                    <th class="py-3 pr-4">Total</th>--}}
            {{--                                </tr>--}}
            {{--                                </thead>--}}

            {{--                                <tbody class="divide-y">--}}
            {{--                                @foreach ($recentBookings as $booking)--}}
            {{--                                    <tr class="hover:bg-gray-50">--}}
            {{--                                        <td class="py-3 pr-4 font-medium text-gray-800">{{ $booking->nama_pemesan }}</td>--}}
            {{--                                        <td class="py-3 pr-4 capitalize text-gray-700">{{ $booking->tipe_kamar }}</td>--}}
            {{--                                        <td class="py-3 pr-4 text-gray-700">{{ $booking->durasi_menginap }} malam</td>--}}
            {{--                                        <td class="py-3 pr-4 font-semibold text-gray-800">--}}
            {{--                                            Rp {{ number_format($booking->total_bayar, 0, ',', '.') }}--}}
            {{--                                        </td>--}}
            {{--                                    </tr>--}}
            {{--                                @endforeach--}}
            {{--                                </tbody>--}}

            {{--                            </table>--}}
            {{--                        </div>--}}
            {{--                    @endif--}}
            {{--                </div>--}}
            {{--            </div>--}}

        </div>
    </div>
@endsection
