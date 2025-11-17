<div class="bg-white border border-gray-200 rounded-lg p-4">
    @if($bookings->isEmpty())
        <p class="text-sm text-gray-600">Belum ada data booking tersimpan.</p>
    @else
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead>
                <tr class="text-left text-gray-500 border-b">
                    <th class="py-3 pr-4 font-medium">Nama Pemesan</th>
                    <th class="py-3 pr-4 font-medium">Jenis Kelamin</th>
                    <th class="py-3 pr-4 font-medium">Nomor Identitas</th>
                    <th class="py-3 pr-4 font-medium">Tipe Kamar</th>
                    <th class="py-3 pr-4 font-medium">Harga</th>
                    <th class="py-3 pr-4 font-medium">Tanggal Pesan</th>
                    <th class="py-3 pr-4 font-medium">Durasi</th>
                    <th class="py-3 pr-4 font-medium">Breakfast</th>
                    <th class="py-3 pr-4 font-medium">Total Bayar</th>
                    <th class="py-3 pr-4 font-medium">Aksi</th>
                </tr>
                </thead>

                <tbody class="divide-y divide-gray-100">
                @foreach ($bookings as $booking)
                    <tr class="hover:bg-gray-50">
                        <td class="py-3 pr-4 font-medium text-gray-900">{{ $booking->nama_pemesan }}</td>
                        <td class="py-3 pr-4 capitalize text-gray-700">{{ $booking->jenis_kelamin }}</td>
                        <td class="py-3 pr-4 font-mono text-xs text-gray-700">{{ $booking->nomor_identitas }}</td>
                        <td class="py-3 pr-4 capitalize text-gray-700">{{ $booking->tipe_kamar }}</td>
                        <td class="py-3 pr-4 text-gray-700">
                            Rp {{ number_format($booking->harga, 0, ',', '.') }}
                        </td>
                        <td class="py-3 pr-4 text-gray-700">
                            {{ $booking->tanggal_pesan?->format('d/m/Y') }}
                        </td>
                        <td class="py-3 pr-4 text-gray-700">{{ $booking->durasi_menginap }} malam</td>
                        <td class="py-3 pr-4 text-gray-700">
                            {{ $booking->termasuk_breakfast ? 'Ya' : 'Tidak' }}
                        </td>
                        <td class="py-3 pr-4 font-semibold text-gray-900">
                            Rp {{ number_format($booking->total_bayar, 0, ',', '.') }}
                        </td>

                        <td class="py-3 pr-4">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('bookings.edit', $booking) }}"
                                   class="px-3 py-1 text-xs border border-blue-600 text-blue-600 rounded hover:bg-blue-50 transition">
                                    Edit
                                </a>

                                <form action="{{ route('bookings.destroy', $booking) }}"
                                      method="POST"
                                      onsubmit="return confirm('Hapus booking ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-3 py-1 text-xs border border-red-600 text-red-600 rounded hover:bg-red-50 transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>

            </table>
        </div>
    @endif
</div>
