<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookingController extends Controller
{
    private const BASE_PRICES = [
        'standar' => 500000,
        'deluxe' => 1000000,
        'family' => 1500000,
    ];

    public const BREAKFAST_FEE = 80000;

    public function home()
    {
        $rooms = $this->rooms();
        $recentBookings = Booking::latest()->take(5)->get();

        return view('home', compact('rooms', 'recentBookings'));
    }

    public function produk()
    {
        return view('produk', ['rooms' => $this->rooms()]);
    }

    public function harga()
    {
        return view('harga', ['rooms' => $this->rooms()]);
    }

    public function tentang()
    {
        return view('tentang');
    }

    public function create()
    {
        return view('pesan', [
            'rooms' => $this->rooms(),
            'bookings' => Booking::latest()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateBooking($request);
        Booking::create($data);

        return redirect()->route('hasil')->with('success', 'Booking berhasil disimpan!');
    }

    public function index()
    {
        return view('hasil', [
            'bookings' => Booking::latest()->get(),
            'rooms' => $this->rooms(),
        ]);
    }

    public function edit(Booking $booking)
    {
        return view('pesan', [
            'rooms' => $this->rooms(),
            'bookings' => Booking::latest()->get(),
            'booking' => $booking,
        ]);
    }

    public function update(Request $request, Booking $booking)
    {
        $data = $this->validateBooking($request);
        $booking->update($data);

        return redirect()->route('hasil')->with('success', 'Booking diperbarui.');
    }

    public function destroy(Booking $booking)
    {
        $booking->delete();

        return back()->with('success', 'Booking dihapus.');
    }

    private function validateBooking(Request $request): array
    {
        $validated = $request->validate(
            [
                'nama_pemesan' => ['required', 'string', 'max:255'],
                'jenis_kelamin' => ['required', Rule::in(['laki', 'perempuan'])],
                'nomor_identitas' => ['required', 'digits:16'],
                'tipe_kamar' => ['required', Rule::in(['standar', 'deluxe', 'family'])],
                'tanggal_pesan' => ['required', 'date_format:d/m/Y'],
                'durasi_menginap' => ['required', 'numeric'],
                'termasuk_breakfast' => ['nullable'],
            ],
            [
                'nomor_identitas.digits' => 'isian salah.. data harus 16 digit',
                'durasi_menginap.numeric' => 'Durasi menginap harus berupa angka',
            ]
        );

        $validated['harga'] = $this->getBasePrice($validated['tipe_kamar']);
        $validated['termasuk_breakfast'] = $request->boolean('termasuk_breakfast');
        $validated['tanggal_pesan'] = Carbon::createFromFormat('d/m/Y', $validated['tanggal_pesan'])->format('Y-m-d');
        $validated['total_bayar'] = $this->calculateTotal(
            $validated['harga'],
            (int) $validated['durasi_menginap'],
            $validated['termasuk_breakfast']
        );

        return $validated;
    }

    private function getBasePrice(string $tipeKamar): int
    {
        return self::BASE_PRICES[$tipeKamar] ?? 0;
    }

    private function calculateTotal(int $harga, int $durasi, bool $breakfast): int
    {
        $total = $harga * $durasi;

        if ($durasi > 3) {
            $total = (int) round($total * 0.9);
        }

        if ($breakfast) {
            $total += self::BREAKFAST_FEE;
        }

        return $total;
    }

    private function rooms(): array
    {
        return [
            'standar' => [
                'key' => 'standar',
                'name' => 'Standard Room',
                'description' => 'Kamar nyaman dengan desain minimalis, cocok untuk perjalanan singkat.',
                'price' => self::BASE_PRICES['standar'],
                'image' => '/images/rooms/standard.jpg',
                'perks' => ['Kasur queen', 'Wi-Fi 30mbps', 'Air panas', 'Free Parking'],
            ],
            'deluxe' => [
                'key' => 'deluxe',
                'name' => 'Deluxe Room',
                'description' => 'Lebih luas dengan area kerja dan sofabed, suasana modern nan hangat.',
                'price' => self::BASE_PRICES['deluxe'],
                'image' => '/images/rooms/deluxe.jpg',
                'perks' => ['Kasur king', 'Pemandangan kota', 'Mini bar', 'Taman'],
            ],
            'family' => [
                'key' => 'family',
                'name' => 'Family Room',
                'description' => 'Pilihan untuk keluarga, ruang lega plus area duduk dan balkon.',
                'price' => self::BASE_PRICES['family'],
                'image' => '/images/rooms/family.jpg',
                'perks' => ['2 Kasur queen', 'Balkon luas', 'Sarapan 2 pax', 'Kolam Berenang'],
            ],
        ];
    }
}
