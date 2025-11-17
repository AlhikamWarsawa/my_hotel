<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hotel Booking')</title>

    {{-- Font & Tailwind --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'ui-sans-serif', 'system-ui'] }
                }
            }
        }
    </script>
</head>

<body class="bg-white text-gray-800 font-sans">
<div class="min-h-screen flex flex-col">

    {{-- NAV --}}
    <nav class="bg-[#f7f1e8] border-b border-gray-200 sticky top-0 z-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">

                <a href="{{ route('home') }}" class="flex items-center gap-2 font-semibold text-lg text-gray-900">
                    <img src="{{ asset('images/my_hotel.png') }}" alt="Logo" class="h-10 w-auto">
                </a>

                <div class="flex items-center space-x-1 text-sm font-medium">
                    @php
                        $nav = [
                            ['route' => 'produk', 'label' => 'Produk'],
                            ['route' => 'harga', 'label' => 'Daftar Harga'],
                            ['route' => 'tentang', 'label' => 'Tentang Kami'],
                            ['route' => 'pesan',  'label' => 'Pesan Kamar'],
                        ];
                    @endphp

                    @foreach ($nav as $item)
                        <a href="{{ route($item['route']) }}"
                           class="px-3 py-2 rounded-md transition
                               {{ request()->routeIs($item['route'])
                                   ? 'bg-gray-200 text-gray-900'
                                   : 'text-gray-700 hover:bg-gray-100' }}">
                            {{ $item['label'] }}
                        </a>
                    @endforeach
                </div>

            </div>
        </div>
    </nav>

    {{-- SUCCESS MESSAGE --}}
    <main class="flex-1">
        @if (session('success'))
            <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 mt-6">
                <div class="rounded-md bg-green-50 border border-green-300 text-green-700 px-4 py-3">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="border-t border-gray-300 bg-white mt-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex items-center justify-center text-sm text-gray-600">
            <span>&copy; {{ date('Y') }} Hotel Booking</span>
        </div>
    </footer>

</div>

@stack('scripts')
</body>
</html>
