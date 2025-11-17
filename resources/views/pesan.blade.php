@extends('layout')

@section('title', 'Pesan Kamar')

@section('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 space-y-10">

        <div class="bg-white border border-gray-200 rounded-lg p-8">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <p class="text-sm text-gray-500">Form Pemesanan</p>
                    <h1 class="text-2xl font-semibold text-gray-900">Hitung Total & Simpan Booking</h1>
                    <p class="text-gray-600 mt-1">
                        Harga mengikuti tipe kamar. Tekan "Hitung Total" untuk melihat biaya sebelum disimpan.
                    </p>
                </div>

                <a href="{{ route('hasil') }}" class="text-blue-600 hover:underline text-sm font-medium">
                    Lihat Tabel
                </a>
            </div>

            @php
                $roomPrices = collect($rooms)->mapWithKeys(fn($room) => [$room['key'] => $room['price']]);
                $selectedType = old('tipe_kamar', $booking->tipe_kamar ?? 'standar');
                $filledHarga = old('harga', $roomPrices[$selectedType] ?? '');
                $filledTanggal = old('tanggal_pesan', isset($booking) ? optional($booking->tanggal_pesan)->format('d/m/Y') : '');
                $datePickerValue = $filledTanggal ? \Carbon\Carbon::createFromFormat('d/m/Y', $filledTanggal)->format('Y-m-d') : '';
                $hasBreakfast = old('termasuk_breakfast', $booking->termasuk_breakfast ?? false);
            @endphp

            <form action="{{ isset($booking) ? route('bookings.update', $booking) : route('booking.store') }}"
                  method="POST"
                  class="grid md:grid-cols-2 gap-6">
                @csrf
                @isset($booking)
                    @method('PUT')
                @endisset

                {{-- LEFT FORM --}}
                <div class="space-y-4">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pemesan</label>
                        <input type="text" name="nama_pemesan"
                               value="{{ old('nama_pemesan', $booking->nama_pemesan ?? '') }}"
                               class="w-full rounded-md border border-gray-300 px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                               required>
                        @error('nama_pemesan')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                        <select name="jenis_kelamin"
                                class="w-full rounded-md border border-gray-300 px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                                required>
                            <option value="">Pilih</option>
                            <option value="laki" {{ old('jenis_kelamin', $booking->jenis_kelamin ?? '') === 'laki' ? 'selected' : '' }}>Laki-laki</option>
                            <option value="perempuan" {{ old('jenis_kelamin', $booking->jenis_kelamin ?? '') === 'perempuan' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                        @error('jenis_kelamin')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Identitas</label>
                        <input type="text" name="nomor_identitas" maxlength="16" minlength="16"
                               value="{{ old('nomor_identitas', $booking->nomor_identitas ?? '') }}"
                               placeholder="16 digit"
                               class="w-full rounded-md border border-gray-300 px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                               required>
                        @error('nomor_identitas')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Kamar</label>
                        <select name="tipe_kamar" id="tipe_kamar"
                                class="w-full rounded-md border border-gray-300 px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                                required>
                            <option value="">Pilih tipe kamar</option>
                            @foreach ($rooms as $room)
                                <option value="{{ $room['key'] }}" {{ $selectedType === $room['key'] ? 'selected' : '' }}>
                                    {{ $room['name'] }} - Rp {{ number_format($room['price'], 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                        @error('tipe_kamar')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Harga</label>
                        <input type="text" id="harga"
                               class="w-full rounded-md border border-gray-300 px-3 py-2 bg-gray-100"
                               value="{{ number_format($filledHarga, 0, ',', '.') }}" readonly>
                    </div>
                </div>

                {{-- RIGHT FORM --}}
                <div class="space-y-4">

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pesan</label>

                        <div class="relative max-w-sm">
                            <div class="absolute inset-y-0 start-0 flex items-center ps-3 pointer-events-none">
                                <svg class="w-4 h-4 text-body" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24"><path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 10h16m-8-3V4M7 7V4m10 3V4M5 20h14a1 1 0 0 0 1-1V7a1 1 0 0 0-1-1H5a1 1 0 0 0-1 1v12a1 1 0 0 0 1 1Zm3-7h.01v.01H8V13Zm4 0h.01v.01H12V13Zm4 0h.01v.01H16V13Zm-8 4h.01v.01H8V17Zm4 0h.01v.01H12V17Zm4 0h.01v.01H16V17Z"/></svg>
                            </div>
                            <input
                                type="date"
                                id="tanggal_picker"
                                value="{{ $datePickerValue }}"
                                class="block w-full ps-9 pe-3 py-2.5 border border-gray-300 text-gray-700 text-sm rounded-md focus:ring-blue-500 focus:border-blue-500 shadow-xs pad"
                                placeholder="Pilih tanggal">
                            <input type="hidden" name="tanggal_pesan" id="tanggal_pesan_hidden" value="{{ $filledTanggal }}">
                        </div>

                        @error('tanggal_pesan')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Durasi Menginap (malam)</label>
                        <input type="number" name="durasi_menginap" id="durasi_menginap"
                               value="{{ old('durasi_menginap', $booking->durasi_menginap ?? '') }}"
                               min="1"
                               class="w-full rounded-md border border-gray-300 px-3 py-2 focus:ring-blue-500 focus:border-blue-500"
                               required>
                        @error('durasi_menginap')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center gap-2 pt-1">
                        <input type="checkbox" name="termasuk_breakfast" id="termasuk_breakfast"
                               value="1"
                               {{ $hasBreakfast ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <label for="termasuk_breakfast" class="text-sm text-gray-700">Termasuk Breakfast</label>
                    </div>

                    <div class="flex items-center gap-3 pt-2">
                        <button type="button" id="btnHitung"
                                class="px-4 py-2 rounded-md border border-gray-300 text-gray-700 hover:bg-gray-100 transition">
                            Hitung Total
                        </button>

                        <div class="flex-1">
                            <label class="block text-xs text-gray-700 mb-1">Total Bayar</label>
                            <input type="text" id="total_bayar_display" readonly
                                   class="w-full rounded-md border border-gray-300 px-3 py-2 bg-gray-100 font-semibold">
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                                class="px-6 py-3 rounded-md bg-blue-600 text-white font-medium hover:bg-blue-700 transition">
                            {{ isset($booking) ? 'Update Booking' : 'Simpan Booking' }}
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- TABLE --}}
        <div class="space-y-3">
            <h2 class="text-xl font-semibold text-gray-900">Data Booking Tersimpan</h2>
            @include('partials.bookings-table', ['bookings' => $bookings])
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        const roomPrices = @json($roomPrices);
        const formatter = new Intl.NumberFormat('id-ID');

        const tipeSelect = document.getElementById('tipe_kamar');
        const hargaInput = document.getElementById('harga');
        const durasiInput = document.getElementById('durasi_menginap');
        const breakfastInput = document.getElementById('termasuk_breakfast');
        const tanggalPicker = document.getElementById('tanggal_picker');
        const tanggalHidden = document.getElementById('tanggal_pesan_hidden');
        const formEl = document.querySelector('form');
        const totalDisplay = document.getElementById('total_bayar_display');
        const btnHitung = document.getElementById('btnHitung');

        function setHarga() {
            const tipe = tipeSelect.value;
            hargaInput.value = formatter.format(roomPrices[tipe] || 0);
        }

        function syncTanggal() {
            if (!tanggalPicker || !tanggalHidden) return;

            if (!tanggalPicker.value) {
                tanggalHidden.value = '';
                return;
            }

            const [year, month, day] = tanggalPicker.value.split('-');
            tanggalHidden.value = `${day}/${month}/${year}`;
        }

        function hitungTotal() {
            const tipe = tipeSelect.value;
            const harga = roomPrices[tipe] || 0;
            const durasi = parseInt(durasiInput.value, 10);

            if (isNaN(durasi)) {
                alert('Durasi menginap harus angka.');
                return;
            }

            let total = harga * durasi;
            if (durasi > 3) total = Math.round(total * 0.9);
            if (breakfastInput.checked) total += {{ \App\Http\Controllers\BookingController::BREAKFAST_FEE }};

            totalDisplay.value = formatter.format(total);
        }

        tipeSelect?.addEventListener('change', () => {
            setHarga();
            totalDisplay.value = '';
        });

        tanggalPicker?.addEventListener('change', syncTanggal);

        formEl?.addEventListener('submit', syncTanggal);

        btnHitung?.addEventListener('click', hitungTotal);

        document.addEventListener('DOMContentLoaded', () => {
            setHarga();
            syncTanggal();
        });
    </script>
@endpush
