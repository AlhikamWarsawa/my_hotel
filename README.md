Struktur / Hirarki Folder
- app/: kode inti aplikasi (controller, model, policy, provider) yang memuat logika domain.
- bootstrap/: inisialisasi Laravel dan cache autoloader yang dipanggil oleh public/index.php.
- config/: file konfigurasi untuk database, cache, queue, mail, logging, dan layanan pihak ketiga.
- database/: migration, seeder, dan factory untuk membangun serta menyiapkan data uji/awal.
- public/: titik masuk HTTP (index.php) dan aset web publik (favicon, robots.txt).
- resources/: view Blade, komponen front-end, dan aset yang diproses Vite/Tailwind.
- routes/: definisi rute HTTP/API/console lengkap dengan middleware.
- storage/: log aplikasi, cache, file upload, dan compiled views (tidak boleh diekspos publik).
- tests/: pengujian (Pest/PHPUnit) untuk menjaga stabilitas perilaku aplikasi.
- vendor/ dan node_modules/: dependensi PHP dan JavaScript yang di-install oleh Composer/NPM.

Sumber Daya Pemrograman
- Bahasa & runtime: PHP ^8.2 (lihat composer.json) serta Node.js/NPM untuk toolchain front-end.
- Framework backend: Laravel ^12.0 dengan Tinker (REPL) dan utilitas Artisan.
- Tooling front-end: Vite, Tailwind CSS, axios (lihat package.json) untuk build dan HTTP client.
- Kualitas & uji: Laravel Pint untuk linting PHP; Pest/PHPUnit untuk pengujian otomatis.
- Konfigurasi lingkungan: file .env (salin dari .env.example) memuat APP_KEY, database, mail, cache, dan queue; jangan commit kredensial.
