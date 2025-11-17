@extends('layout')

@section('title', 'Tentang Kami')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <div class="bg-white border border-gray-200 rounded-lg p-8 space-y-6">

            <p class="text-sm text-gray-500">Tentang Kami</p>

            <h1 class="text-3xl font-semibold text-gray-900">
                Tentang Hotel
            </h1>

            <p class="text-gray-700 leading-relaxed">
                The Hotel adalah penginapan modern yang mengutamakan kenyamanan, kebersihan, dan
                pelayanan hangat. Berlokasi strategis dekat pusat kota, kami menyediakan akses mudah ke
                area bisnis, kuliner, dan destinasi wisata. Setiap kamar dirancang untuk memberikan
                pengalaman menginap yang tenang dengan fasilitas lengkap bagi tamu bisnis maupun liburan.
            </p>

            <div class="grid sm:grid-cols-2 gap-4">
                <div class="p-4 rounded-md bg-gray-50 space-y-2">
                    <h3 class="font-semibold text-gray-900">Alamat</h3>
                    <p class="text-sm text-gray-700">
                        Jl. Pangrango No.9A, Babakan, Kecamatan Bogor Tengah, Kota Bogor, Jawa Barat 16150                    </p>
                </div>

                <div class="p-4 rounded-md bg-gray-50 space-y-2">
                    <h3 class="font-semibold text-gray-900">Kontak</h3>
                    <p class="text-sm text-gray-700">
                        Telepon: 02518348040<br>
                        Email: <a href="mailto:reservation@thehotel.com" class="text-blue-600 hover:underline">reservation@thehotel.com</a>
                    </p>
                </div>
            </div>
            <div class="justify-center">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d4190.525537133044!2d106.80070537524156!3d-6.590514393403174!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c55683bc6b8f%3A0x7f2d75410a7c6de9!2sThe%20Mirah%20Bogor!5e1!3m2!1sid!2sid!4v1763346088981!5m2!1sid!2sid"
                    width="770" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade" class="rounded-lg">
                </iframe>
            </div>
        </div>

    </div>
@endsection
