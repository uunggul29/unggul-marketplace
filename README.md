# 📝 Panduan Penggunaan - Unggul Marketplace

Project ini adalah platform e-commerce berbasis **Laravel 12** yang terintegrasi dengan payment gateway **Midtrans**.

## 🚀 Prasyarat Sistem

* PHP >= 8.2
* Composer
* Node.js & NPM
* MySQL/MariaDB

---

## 🛠️ Langkah Instalasi

1. **Clone & Install**:
```bash
composer install
npm install && npm run build

```


2. **Environment**:
Salin `.env.example` menjadi `.env` dan sesuaikan koneksi database kamu.
3. **Migrate & Seed** (Menggunakan 20 data dummy yang sudah dibuat):
```bash
php artisan migrate:fresh --seed

```


4. **Jalankan Project**:
```bash
php artisan serve

```



---

## 💳 Konfigurasi Payment Gateway (Midtrans)

Untuk mencoba fitur transaksi, kamu wajib melakukan konfigurasi berikut:

### 1. Akun Sandbox Midtrans

* Daftar/Login ke [Midtrans Dashboard](https://dashboard.midtrans.com/).
* Pilih mode **Sandbox** (untuk testing).
* Pergi ke menu **Settings > Access Keys**.
* Salin `Server Key` dan `Client Key` ke file `.env` project:
```env
MIDTRANS_SERVER_KEY=isi_dengan_server_key_anda
MIDTRANS_CLIENT_KEY=isi_dengan_client_key_anda
MIDTRANS_IS_PRODUCTION=false

```



### 2. Menggunakan Ngrok (Opsional tapi Disarankan)

Karena Midtrans perlu mengirimkan "Notification" (status sukses/gagal) ke website kamu, website kamu harus bisa diakses publik secara online.

* Jalankan Ngrok: `ngrok http 8000`
* Salin URL dari Ngrok (contoh: `https://abcd-123.ngrok-free.app`) dan masukkan ke Dashboard Midtrans di bagian **Settings > Configuration > Payment Notification URL**.

---

## 🧪 Simulasi Pembayaran (Testing)

Setelah checkout, kamu akan mendapatkan nomor **Virtual Account** atau **QR Code**. Gunakan link berikut untuk melakukan simulasi bayar tanpa menggunakan uang asli:

1. **Virtual Account Simulator**:
Gunakan [Midtrans VA Simulator](https://www.google.com/search?q=https://simulator.sandbox.midtrans.com/openid/login). Masukkan nomor VA yang muncul di website untuk melakukan pembayaran sukses.
2. **E-Wallet (GoPay/QRIS)**:
Gunakan aplikasi **Gopay Simulator** di Playstore atau cukup klik "Simulate Success" jika tombol tersebut tersedia di halaman Snap Popup.
3. **Dokumentasi Testing Lengkap**:
[Midtrans Testing Guide](https://www.google.com/search?q=https://docs.midtrans.com/en/technical-reference/sandbox-test-credentials) (Berisi daftar nomor kartu kredit dummy dan panduan lainnya).

---

## 👤 Akun Akses (Demo)

Gunakan kredensial berikut untuk mencoba fitur-fitur di dalam aplikasi:

| Role | Email | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@gmail.com` | `admin1234` | Akses penuh manajemen produk di route `/admin` |
| **User** | `user@gmail.com` | `user1234` | Akses katalog, keranjang, dan riwayat pesanan |

---

## 🛠️ Panduan Penggunaan & Pembayaran

### 1. Integrasi Payment Gateway (Midtrans)
Untuk mencoba fitur pembayaran, pastikan Anda telah mengatur API Key di file `.env`:
- `MIDTRANS_SERVER_KEY`: Ambil dari Dashboard Sandbox Midtrans.
- `MIDTRANS_CLIENT_KEY`: Ambil dari Dashboard Sandbox Midtrans.

### 2. Menggunakan Ngrok (Webhook/Notification)
Agar status pembayaran berubah secara otomatis dari *Pending* menjadi *Success*, Midtrans perlu mengirimkan notifikasi ke local server Anda.
- Jalankan Ngrok: `ngrok http 8000`
- Salin URL Ngrok ke bagian **Notification URL** di Dashboard Midtrans.

### 3. Simulasi Pembayaran
Setelah melakukan checkout dan mendapatkan Virtual Account atau QRIS, gunakan link berikut untuk melakukan simulasi bayar tanpa uang asli:
- **Simulator VA & E-Wallet:** [Midtrans Sandbox Simulator](https://simulator.sandbox.midtrans.com/)
- **Petunjuk Testing:** [Dokumentasi Testing Midtrans](https://docs.midtrans.com/en/technical-reference/sandbox-test-credentials)

Cara Update
- Add: git add .
- Commit: git commit -m "pembaruan"
- Push: git push origin main
