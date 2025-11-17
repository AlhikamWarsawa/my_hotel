@extends('layout')

@section('title', 'Data Booking')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-6">

        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-500">Data Booking</p>
                <h1 class="text-2xl font-semibold text-gray-900">Rekap Pemesanan</h1>
                <p class="text-gray-600 mt-1">
                    Daftar booking yang sudah tersimpan. Tampil sederhana dan mudah dibaca.
                </p>
            </div>

            <a href="{{ route('pesan') }}"
               class="px-5 py-3 rounded-md bg-blue-600 text-white font-medium hover:bg-blue-700 transition">
                Tambah Booking
            </a>
        </div>

        @include('partials.bookings-table', ['bookings' => $bookings])

    </div>
@endsection
