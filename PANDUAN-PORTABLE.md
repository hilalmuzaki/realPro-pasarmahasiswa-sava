# Panduan Paket Portable (Offline / Tanpa Setup)

Proyek ini sudah dikonfigurasi agar bisa dibungkus menjadi **1 file ZIP portable** untuk klien non-tech: klien cukup **ekstrak ZIP lalu double-click `MULAI.bat`**, tanpa menyentuh terminal, tanpa install PHP/Node.js/Composer/XAMPP, dan tanpa perlu menjalankan `db:seed` manual.

---

## Cara Menjalankan Aplikasi

1. Ekstrak file `pasarmahasiswa-portable.zip` ke folder mana saja (misal `Documents\PasarMahasiswa`).
2. Buka folder hasil ekstrak, lalu **double-click `MULAI.bat`**.
3. Browser akan otomatis terbuka ke `http://127.0.0.1:8000`.
4. **Jangan tutup** jendela hitam (`MULAI.bat`) selama menggunakan aplikasi. Tutup jendela tersebut jika sudah selesai.

> **Catatan:** Jika database terhapus atau ingin di-reset ke data awal, cukup hapus file `database\database.sqlite` lalu double-click `MULAI.bat` lagi — database dan data awal (`db:seed`) akan dibuat ulang secara otomatis.
