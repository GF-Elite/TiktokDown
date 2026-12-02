<div align="center">

# 🎬 TiktokDown

**TikTok Video & Audio Downloader Berbasis Web yang Ringan dan Cepat**

[![PHP Version](https://img.shields.io/badge/PHP-8.0%2B-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![Platform](https://img.shields.io/badge/Platform-Termux%20%7C%20Linux%20%7C%20Windows-2ea44f?style=for-the-badge&logo=linux&logoColor=white)](#)
[![GitHub Repo](https://img.shields.io/badge/GitHub-GF--Elite%2FTiktokDown-181717?style=for-the-badge&logo=github&logoColor=white)](https://github.com/GF-Elite/TiktokDown)

*Tiktok downloader vibes coding — Solusi praktis untuk mengunduh konten TikTok langsung melalui browser.*

</div>

---

## 📖 Tentang Proyek

**TiktokDown** adalah aplikasi web berbasis **PHP Native** yang dirancang untuk memudahkan pengguna mengunduh konten TikTok dengan cepat tanpa ribet. Dibangun dengan struktur yang ringan dan modular, aplikasi ini sangat cocok dijalankan baik di server lokal (PC/Laptop) maupun langsung melalui perangkat Android menggunakan **Termux**.

---

## ✨ Fitur Utama

- 🚀 **Ringan & Cepat:** Dibangun menggunakan PHP Native tanpa *framework* berat sehingga hemat sumber daya.
- 🔌 **Arsitektur API Terpisah:** Menggunakan sistem *proxy* API tersendiri (`api/proxy.php`) untuk memproses permintaan secara efisien.
- ⚙️ **Konfigurasi Modular:** Pengaturan API dan aplikasi dipisahkan di dalam folder `config/` agar mudah dikustomisasi.
- 📱 **Kompatibel dengan Termux:** Dapat dijalankan langsung di perangkat Android menggunakan PHP Built-in Web Server.
- 🎨 **Antarmuka Sederhana:** Desain web yang bersih, responsif, dan ramah pengguna.

---

## 🛠️ Teknologi yang Digunakan

- **Backend:** PHP 8.0+ (Native) & PHP cURL Extension
- **Frontend:** HTML5, CSS3, JavaScript (Vanilla)
- **Integrasi:** REST API

---

## 📂 Struktur Direktori

```text
TiktokDown/
├── api/
│   └── proxy.php        # Endpoint proxy untuk memproses request API TikTok
├── assets/              # File statis (CSS, JS, gambar/ikon)
├── config/
│   └── config.php       # File konfigurasi utama aplikasi dan API
├── index.php            # Halaman utama antarmuka pengguna (UI)
└── README.md            # Dokumentasi proyek
```
*(Catatan: Struktur folder dapat berkembang seiring pembaruan versi proyek).*

---

## 📋 Persyaratan Sistem

Sebelum menjalankan proyek ini, pastikan perangkat Anda telah memenuhi persyaratan berikut:

- **Sistem Operasi:** Android (via Termux), Linux, macOS, atau Windows.
- **PHP:** Versi `8.0` atau lebih baru.
- **Ekstensi PHP:** `php-curl` aktif.
- **Tools:** `git` (untuk meng-clone repositori) & koneksi internet yang stabil.

---

## 🚀 Panduan Instalasi & Penggunaan

### 📱 Menggunakan Termux (Android)

1. **Perbarui paket Termux:**
   ```bash
   pkg update && pkg upgrade -y
   ```

2. **Instal paket yang dibutuhkan (PHP, Git, cURL):**
   ```bash
   pkg install php git curl -y
   ```

3. **Clone repositori ini:**
   ```bash
   git clone https://github.com/GF-Elite/TiktokDown.git
   ```

4. **Masuk ke direktori proyek:**
   ```bash
   cd TiktokDown
   ```

5. **Jalankan server lokal PHP:**
   ```bash
   php -S 0.0.0.0:8080
   ```

6. **Buka aplikasi:**
   Buka browser di HP Anda dan akses alamat: `http://127.0.0.1:8080`

---

### 💻 Menggunakan Linux / PC

1. **Clone repositori & masuk ke folder:**
   ```bash
   git clone https://github.com/GF-Elite/TiktokDown.git
   cd TiktokDown
   ```

2. **Jalankan PHP Built-in Server:**
   ```bash
   php -S 0.0.0.0:8080
   ```

3. **Akses melalui browser:**
   Buka `http://localhost:8080` atau `http://127.0.0.1:8080`.

---

## 🔧 Konfigurasi

Jika Anda ingin menyesuaikan *endpoint* API atau pengaturan server lainnya, silakan buka dan ubah file konfigurasi pada direktori berikut:

```text
config/config.php
```
Pastikan *endpoint* API yang digunakan masih aktif sebelum menjalankan aplikasi.

---

## 🐛 Pelaporan Bug & Permintaan Fitur

Menemukan *bug*, kendala saat instalasi, atau memiliki ide fitur baru? Jangan ragu untuk melaporkannya melalui halaman [GitHub Issues](https://github.com/GF-Elite/TiktokDown/issues).

---

## 🤝 Kontribusi

Kontribusi dari komunitas sangat terbuka dan dihargai! Jika Anda ingin berkontribusi:

1. **Fork** repositori ini.
2. Buat *branch* fitur baru (`git checkout -b fitur-keren`).
3. Lakukan perubahan dan *commit* (`git commit -m 'Menambahkan fitur keren'`).
4. *Push* ke *branch* tersebut (`git push origin fitur-keren`).
5. Buat **Pull Request** baru.

---

## ⚠️ Disclaimer

Proyek ini dibuat semata-mata untuk **tujuan edukasi dan pembelajaran**. Pengguna bertanggung jawab penuh atas setiap konten yang diunduh, termasuk kepatuhan terhadap hukum hak cipta dan Ketentuan Layanan (Terms of Service) yang berlaku di TikTok.

---

<div align="center">

**Dikembangkan oleh [GF-Elite](https://github.com/GF-Elite)**

Jika proyek ini membantu Anda, jangan lupa untuk memberikan ⭐ **Star** pada repositori ini!

*Made with ❤️ by GF-Elite*

</div>
