# DEPLOY 0.11.0 · meagency.co.id

Tema saja. Isi: foto "Cara kami bekerja" bisa diatur per langkah di setiap halaman layanan
(lihat `CHANGELOG.md`). Tanpa perubahan data: sebelum `foto_id` diisi, semua halaman tampil sama
seperti 0.10.1.

## 1. Pasang tema

- **wp-admin / konektor**: Tampilan → Tema → MEA Orbit → **Update now** (muncul setelah PR rilis
  di-merge dan manifest diperbarui; Dasbor → Pembaruan → **Periksa lagi**).
- **Unggah zip**: `mea-orbit-0.11.0.zip` → **Ganti yang terpasang dengan yang diunggah**.
- **Purge cache FastCGI** di panel hosting **dan Cloudflare** (versi foto bawaan berganti `?v=0.11.0`).

## 2. Cek

- Satu halaman layanan (mis. `/jasa-performance-ads/`): section "Cara kami bekerja" sama seperti
  sebelumnya, foto berganti saat scroll.
- wp-admin → edit halaman layanan → meta box: setiap baris "Cara kerja" punya **Pilih gambar** dan
  **Alt foto langkah**; tombol juga jalan di baris dari **Tambah baris**.
- REST: `GET /wp-json/wp/v2/pages/<id>?context=edit` → `meta.mea_langkah[*]` berisi `foto_id` dan
  `foto_alt` (0 / kosong untuk baris lama).

## 3. Isi foto per halaman (terpisah, lewat konektor)

`POST /wp-json/wp/v2/pages/<id>` dengan `meta.mea_langkah` lengkap (semua baris, judul dan deskripsi
lama ikut dikirim) + `foto_id` / `foto_alt` di langkah yang diberi foto. Simpan cadangan nilai lama
`mea_langkah` sebelum menulis. Foto disarankan landscape ≥ 1024 px; ditampilkan terpotong 1:1 di
tengah, jadi subjek sebaiknya di tengah. Purge cache halaman setelahnya.

Rollback: unggah `mea-orbit-0.10.1.zip`. Meta `foto_id`/`foto_alt` yang sudah terisi diabaikan
0.10.1 (foto bawaan tampil lagi); lewat REST tema lama menolak update `mea_langkah` yang masih
membawa kedua kunci itu, jadi kirim tanpa kunci tersebut.
