# 🚉 Commuter Line Route Tracker (Lin Tangerang)

Aplikasi web interaktif untuk memonitor rute KRL Commuter Line dan mengeksplorasi profil stasiun secara mendalam. Proyek ini menggabungkan manajemen data modern dengan fitur pelacakan lokasi berbasis real-time.

## ✨ Fitur Utama
- **📍 Real-time Proximity:** Menggunakan Geolocation API untuk menghitung jarak pengguna ke stasiun terdekat secara dinamis tanpa refresh halaman.
- **🗺️ Interactive Route Map:** Visualisasi rute Lin Tangerang dengan desain grid vertikal yang modern dan responsif.
- **🌐 Multilingual Support:** Konten profil stasiun (Sejarah & Deskripsi) tersedia dalam Bahasa Indonesia dan Inggris.
- **🛠️ Admin Panel:** Dibangun dengan Filament PHP untuk manajemen data stasiun, koordinat GPS, dan galeri fasilitas dengan mudah.
- **🖼️ Image Gallery:** Galeri foto fasilitas stasiun yang terintegrasi dengan filesystem Laravel.

## 🚀 Tech Stack
- **Framework:** Laravel 11
- **Frontend:** Livewire 3, Tailwind CSS, Alpine.js
- **Database:** SQLite
- **Admin Portal:** Filament PHP
- **Deployment Ready:** Optimized for WSL2 (Ubuntu) environment

## 🛠️ Instalasi (Lokal)

1. Clone repository:
   bash
   git clone https://https://github.com/mohammadnabilhilmy/profil-stasiun-jabodetabek
2. Install dependencies:
3. Setup environment:
   Bash
   cp .env.example .env
   php artisan key:generate
4. Jalankan migrasi & link storage:
   Bash
   php artisan migrate
   php artisan storage:link
5. Jalankan server:
   Bash
   php artisan serve
 