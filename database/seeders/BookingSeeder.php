<?php

namespace Database\Seeders;

use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $samples = [
            [
                'nama_pemesan' => 'Alya Rahman',
                'jenis_kelamin' => 'perempuan',
                'nomor_identitas' => '1234567890123456',
                'tipe_kamar' => 'standar',
                'durasi_menginap' => 2,
                'termasuk_breakfast' => false,
                'tanggal_pesan' => Carbon::now()->subDays(2),
            ],
            [
                'nama_pemesan' => 'Bima Santosa',
                'jenis_kelamin' => 'laki',
                'nomor_identitas' => '6543210987654321',
                'tipe_kamar' => 'deluxe',
                'durasi_menginap' => 4,
                'termasuk_breakfast' => true,
                'tanggal_pesan' => Carbon::now()->subDay(),
            ],
            [
                'nama_pemesan' => 'Citra Lestari',
                'jenis_kelamin' => 'perempuan',
                'nomor_identitas' => '1122334455667788',
                'tipe_kamar' => 'family',
                'durasi_menginap' => 5,
                'termasuk_breakfast' => true,
                'tanggal_pesan' => Carbon::now(),
            ],
        ];

        foreach ($samples as $sample) {
            $harga = match ($sample['tipe_kamar']) {
                'standar' => 300000,
                'deluxe' => 500000,
                'family' => 800000,
                default => 0,
            };

            $total = $harga * $sample['durasi_menginap'];
            if ($sample['durasi_menginap'] > 3) {
                $total = (int) round($total * 0.9);
            }
            if ($sample['termasuk_breakfast']) {
                $total += 80000 * $sample['durasi_menginap'];
            }

            Booking::create([
                ...$sample,
                'harga' => $harga,
                'total_bayar' => $total,
            ]);
        }
    }
}
