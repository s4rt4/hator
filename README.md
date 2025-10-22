# 🛡️ Hator - Hash Generator

Hator adalah tool PHP *single-file* yang dirancang untuk developer web yang perlu membuat atau memverifikasi hash password dengan cepat. Fokus utamanya adalah untuk memecahkan masalah kompatibilitas hash saat bekerja dengan CMS modern seperti **WordPress, Joomla, dan Drupal**.

Tool ini berjalan di server lokal Anda, memastikan bahwa hash yang Anda buat 100% kompatibel dengan fungsi `password_hash()` dan `password_verify()` bawaan PHP yang digunakan oleh platform-platform tersebut.

![Hator (create tab)](Screenshot_create_hash.png)
![Hator (verify tab)](Screenshot_verify_hash.png)


---

## Kenapa Hator Dibuat? (Masalah yang Dipecahkan)

Pernah terkunci dari situs Joomla atau WordPress Anda?

Anda mungkin mencoba mengubah password secara manual di **phpMyAdmin**. Anda menggunakan generator MD5 online, menempelkan hash-nya ke tabel `users`, tapi... login tetap **gagal**.

Ini karena CMS modern **tidak lagi** menggunakan MD5. Mereka menggunakan **Bcrypt** (via fungsi `password_hash()` PHP). Hash Bcrypt terlihat sangat berbeda (contoh: `$2y$10$...`) dan menyertakan *salt* di dalamnya.

Hator memecahkan masalah ini dengan:
1.  Menjalankan di `localhost` Anda, menggunakan mesin PHP yang sama dengan CMS Anda.
2.  Menggunakan fungsi `password_hash()` dengan `PASSWORD_DEFAULT` (Bcrypt) untuk membuat hash yang dijamin kompatibel.

---

## Fitur

* **Buat Hash:** Hasilkan hash menggunakan algoritma:
    * **Bcrypt** (Default, Kompatibel dengan WordPress, Joomla, Drupal, Laravel)
    * **SHA-256**
    * **MD5** (Legacy)
* **Verifikasi Hash:** Cek apakah sebuah password (teks biasa) cocok dengan hash yang ada di database Anda. Secara cerdas mendeteksi format (Bcrypt, SHA-256, atau MD5).
* **Satu File:** Cukup unggah `hator.php` ke server Anda dan jalankan. Tidak perlu instalasi atau database.
* **UI Modern:** Tampilan *dark mode* yang bersih dengan aksen emas, menggunakan *tab* untuk navigasi yang mudah.
* **Copy Cepat:** Tombol "Copy" sekali klik untuk hash yang baru dibuat.
* **Favicon Adaptif:** Ikon perisai beradaptasi dengan *light mode* atau *dark mode* browser Anda.

---

## Instalasi & Penggunaan

Tidak ada instalasi yang rumit.

1.  **Unduh File:**
    * `hator.php`
    * `shield-halved-solid.svg` (opsional, untuk favicon)
2.  **Tempatkan di Server:** Buat folder di `localhost` Anda (misal: `C:\laragon\www\hator` atau `/var/www/html/hator`) dan letakkan file-file tersebut di dalamnya.
3.  **Jalankan:** Buka browser Anda dan navigasi ke `http://localhost/hator/hator.php`.

### Cara Reset Password Admin CMS (Contoh Kasus)

1.  Buka Hator di browser Anda.
2.  Pilih tab **Create Hash**.
3.  Masukkan password baru yang Anda inginkan (misal: `admin12345`).
4.  Pastikan algoritma yang dipilih adalah **Bcrypt (Default)**.
5.  Klik tombol "Buat Hash".
6.  Klik tombol **"Copy"** untuk menyalin hash baru (akan terlihat seperti `$2y$10$T8.Bf4cISGW2/C0.1cI8Be...`).
7.  Buka **phpMyAdmin**, pilih database CMS Anda.
8.  Buka tabel pengguna (misal: `wp_users`, `jos_users`).
9.  Edit baris untuk pengguna admin Anda.
10. **Hapus** hash lama di kolom `password` dan **Paste** hash baru yang Anda salin dari Hator.
11. Simpan perubahan.
12. Selesai! Sekarang Anda bisa login ke panel admin CMS Anda dengan password baru (`admin12345`).

---

## Teknologi yang Digunakan

* **Backend:** PHP murni (tidak ada *dependency*)
* **Frontend:** HTML5, CSS3 (Flexbox), dan Vanilla JavaScript (ES6+).
* **Ikon:** Font Awesome (dimuat dari CDN).