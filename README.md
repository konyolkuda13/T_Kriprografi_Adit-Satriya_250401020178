# SIMBAR – CRUD MySQL dengan Kriptografi Stream XOR

**Tugas Sesi 6: Implementasi Kriptografi** — aplikasi PHP + MySQL untuk simulasi CRUD (Create, Read, Update, Delete) pada data barang, di mana data disimpan **terenkripsi** memakai **Stream XOR** (kriptografi simetris).

## Penjelasan Stream XOR

Stream cipher mengenkripsi data dengan meng-XOR-kan plaintext dengan *keystream* semu-acak.
Karena `(P ⊕ K) ⊕ K = P`, proses **dekripsi sama persis dengan enkripsi** dan memakai kunci yang sama (simetris).

Implementasi (`crypto.php`):

1. Kunci rahasia `SECRET_KEY` (di `crypto.php`).
2. Setiap enkripsi membuat **nonce acak 8 byte** → plaintext yang sama menghasilkan ciphertext berbeda (keystream tidak dipakai ulang).
3. **Keystream** = `SHA256(KEY ‖ NONCE ‖ COUNTER)` per blok 32 byte, dipotong sepanjang plaintext.
4. `Ciphertext = Plaintext ⊕ Keystream`.
5. Disimpan di database sebagai `base64(NONCE ‖ CIPHERTEXT)`.

Contoh: `Baju` → `AQIHBwcHBwdF6hoV` (di database).

## Alur CRUD

| Operasi | File | Proses kripto |
|---|---|---|
| Create | `tambah.php` | Semua field (kode, nama, kategori, stok, harga) **dienkripsi** sebelum `INSERT` |
| Read | `dashboard.php` | Data **didekripsi** saat ditampilkan; tombol **Lihat Ciphertext** menampilkan isi mentah database |
| Update | `edit.php` | Data didekripsi untuk mengisi form, lalu **dienkripsi ulang** (nonce baru) saat `UPDATE` |
| Delete | `hapus.php` | `DELETE` berdasarkan id |
| Laporan | `cetak_pdf.php`, `export_excel.php` | Data didekripsi sebelum dicetak/diekspor |

Perbaikan lain: query memakai *prepared statement* (anti SQL injection), semua halaman dilindungi login (`auth.php`), password disimpan sebagai hash (HMAC-SHA256), redirect login yang salah (`login.php`) diperbaiki, validasi tanggal laporan diaktifkan kembali, kolom tabel `barang` diubah menjadi `VARCHAR(255)` karena menampung ciphertext.

## Struktur File

```
simbar/
├── index.php          # login
├── dashboard.php      # Read
├── tambah.php         # Create
├── edit.php           # Update
├── hapus.php          # Delete
├── crypto.php         # Stream XOR (enkripsi/dekripsi)
├── koneksi.php        # koneksi MySQL
├── auth.php           # proteksi sesi
├── cetak_pdf.php      # laporan PDF (Dompdf)
├── export_excel.php   # rekap Excel
├── logout.php
├── db_simbar.sql      # dump database
└── dompdf/            # library Dompdf (letakkan folder dompdf Anda di sini)
```

## Panduan Menjalankan

1. Install **XAMPP** (PHP ≥ 8.0, Apache, MySQL/MariaDB) dan jalankan Apache + MySQL.
2. Salin folder proyek ke `C:\xampp\htdocs\simbar` (pastikan folder `dompdf/` ikut ada).
3. Buka `http://localhost/phpmyadmin` → **Import** → pilih `db_simbar.sql` (database `db_simbar` dibuat otomatis).
4. Jika perlu, sesuaikan `host/user/password` di `koneksi.php`.
5. Buka `http://localhost/simbar/` dan login: **admin / admin**.
6. Coba tambah/edit/hapus barang, lalu klik **Lihat Ciphertext** di dashboard atau cek tabel `barang` di phpMyAdmin untuk melihat data terenkripsi.

> **Catatan:** Jika `SECRET_KEY` di `crypto.php` diganti, data lama tidak bisa didekripsi lagi dan password admin harus dibuat ulang. Stream XOR dengan SHA-256 ini untuk tujuan pembelajaran; untuk produksi gunakan AES-GCM / ChaCha20-Poly1305.
