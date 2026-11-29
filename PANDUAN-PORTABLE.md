# Panduan Paket Portable (Offline / Tanpa Setup)

Proyek ini sudah dikonfigurasi agar bisa dibungkus menjadi **1 file ZIP portable** untuk klien non-tech: klien cukup **ekstrak ZIP lalu double-click `MULAI.bat`**, tanpa menyentuh terminal, tanpa install PHP/Node.js/Composer/XAMPP, dan tanpa perlu menjalankan `db:seed` manual.

---

## Cara Menjalankan Aplikasi (Untuk Klien)

1. *(Disarankan)* Sebelum ekstrak, klik kanan `pasarmahasiswa-portable.zip` → **Properties** → jika ada opsi **Unblock**, centang lalu klik **OK**.
2. Ekstrak file `pasarmahasiswa-portable.zip` ke folder mana saja (misal `Documents\PasarMahasiswa`).
3. Buka folder hasil ekstrak, lalu **double-click `MULAI.bat`**.
4. Jika muncul peringatan **"SmartScreen can't be reached right now"** atau **"Windows protected your PC"**, klik **Run** (atau **More info** → **Run anyway**). Ini wajar saat menjalankan file hasil unduhan internet dalam kondisi offline dan hanya muncul sekali.
5. Tunggu beberapa detik hingga browser otomatis terbuka ke `http://127.0.0.1:8000`.
6. **Jangan tutup** jendela hitam (`MULAI.bat`) selama menggunakan aplikasi. Tutup jendela tersebut jika sudah selesai.

> **Catatan:**
> - **Reset data awal:** Tutup jendela server, hapus file `database\database.sqlite`, lalu double-click `MULAI.bat` lagi — database dan data awal (`db:seed`) akan dibuat ulang otomatis.
> - **Akun Penjual siap pakai** (`/seller`): `rizky.pratama@example.com` / password: `password`.
