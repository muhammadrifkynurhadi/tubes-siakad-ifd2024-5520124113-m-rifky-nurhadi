# SIAKAD - Sistem Informasi Akademik Sederhana

SIAKAD (Sistem Informasi Akademik Sederhana) adalah sebuah aplikasi web berbasis framework Laravel yang dirancang untuk membantu pengelolaan data akademik di perguruan tinggi. Aplikasi ini mengimplementasikan hak akses multi-user (Admin dan Mahasiswa) dengan desain antarmuka modern, minimalis, dan responsif menggunakan Bootstrap 5 dan tema warna Royal Blue.

---

**Link Hosting**

> http://rifky-nurhadi.gt.tc/

---

## 🔐 Akun Demo untuk Pengujian

Berikut adalah kredensial akun yang dapat digunakan untuk masuk ke sistem:

### 👤 Role: Admin

- **Email**: `admin@gmail.com`
- **Password**: `123`

### 🎓 Role: Mahasiswa

- **Nama**: `M Rifky Nurhadi`
- **Email**: `rifky@unsur.ac.id`
- **Password**: `123`

---

## 🛠️ Tech Stack

- **Framework Backend**: Laravel (PHP)
- **Framework Frontend/CSS**: Bootstrap 5 & Bootstrap Icons
- **Database**: MySQL / MariaDB
- **Build Tool**: Vite

---

## 🚀 Fitur Utama

1. **Multi-Role Authentication**: Pembagian hak akses login untuk **Admin** dan **Mahasiswa**.
2. **Dynamic Seeding**: Pengisian data uji (dummy) yang saling berelasi secara otomatis menggunakan Faker.
3. **KRS Management**: Mahasiswa dapat mengambil atau membatalkan mata kuliah secara dinamis sesuai kuota SKS.
4. **PDF Export**: Ekspor Kartu Rencana Studi (KRS) mahasiswa menjadi file PDF siap cetak.
5. **Modern & Minimalist Theme**: Layout dashboard premium dengan visualisasi card/metrik yang bersih serta pagination responsif.

---

## 📄 Deskripsi Setiap Halaman

### 1. Halaman Login (`/login`)

Halaman gerbang masuk aplikasi dengan tampilan modern menggunakan backdrop blur (glassmorphism) dan radial gradient biru yang minimalis. Pengguna masuk menggunakan email dan password yang terdaftar.

### 2. Dashboard Admin (`/dashboard` - Admin)

Panel utama bagi Administrator yang menampilkan kartu-kartu metrik interaktif dengan ikon informatif:

- **Total Dosen**: Jumlah dosen terdaftar.
- **Total Mahasiswa**: Jumlah mahasiswa terdaftar.
- **Mata Kuliah**: Jumlah kelas mata kuliah aktif.
- **Jadwal Aktif**: Jumlah jadwal mengajar.
- **Total Entri KRS**: Total mata kuliah yang sedang diambil oleh seluruh mahasiswa.

### 3. Dashboard Mahasiswa (`/dashboard` - Mahasiswa)

Panel utama bagi Mahasiswa yang menampilkan ringkasan profil akademik mereka:

- Informasi ringkas **NPM** dan nama **Dosen Wali**.
- Kartu **Total SKS** yang telah diambil.
- Tabel daftar mata kuliah yang sedang diikuti saat ini (read-only).

### 4. Data Dosen (`/dosen` - Khusus Admin)

Halaman CRUD untuk mengelola data dosen pengajar:

- Menampilkan daftar dosen lengkap dengan NIDN dan nama.
- Pencarian data dosen secara real-time.
- Tambah, edit, dan hapus profil dosen.

### 5. Data Mahasiswa (`/mahasiswa` - Khusus Admin)

Halaman CRUD untuk mengelola data mahasiswa:

- Menampilkan NPM, nama lengkap, dan penugasan Dosen Wali (pembimbing akademik).
- Pencarian data mahasiswa berdasarkan nama/NPM.
- Formulir tambah dan edit dengan pilihan dropdown Dosen Wali yang tersinkronisasi.

### 6. Mata Kuliah (`/matakuliah` - Khusus Admin)

Halaman CRUD untuk mengelola data kurikulum kuliah:

- Menampilkan kode mata kuliah, nama mata kuliah, dan bobot SKS.
- Tambah, edit, dan hapus mata kuliah.

### 7. Jadwal Perkuliahan (`/jadwal` - Admin & Mahasiswa)

Halaman jadwal kuliah bersama:

- **Admin**: Dapat menambah, mengedit, dan menghapus jadwal (memilih mata kuliah, dosen, kelas, hari, dan jam).
- **Mahasiswa**: Dapat melihat daftar jadwal kuliah aktif secara teratur (read-only).

### 8. KRS Saya (`/krs` - Khusus Mahasiswa)

Halaman interaktif bagi mahasiswa untuk menyusun rencana studi mereka:

- Menampilkan daftar mata kuliah yang telah diambil beserta tombol **Drop** jika ingin membatalkan.
- Menampilkan indikator **Total SKS** yang dinamis.
- Form **Ambil Mata Kuliah** berupa dropdown cerdas yang hanya menampilkan mata kuliah yang _belum_ diambil.
- Tombol **Export PDF** untuk mengunduh cetakan KRS resmi.

### 9. Semua KRS (`/krs-semua` - Khusus Admin)

Halaman monitoring bagi Admin untuk melihat daftar menyeluruh rencana studi yang diambil oleh semua mahasiswa di kampus secara real-time.
