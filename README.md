# 🏢 Aplikasi E-Recruitment & Portofolio Pelamar

Aplikasi berbasis web yang dirancang khusus untuk membantu Tim HRD dalam mengelola data pelamar kerja, meninjau berkas portofolio digital, menyaring kompetensi berdasarkan nilai tes, hingga melakukan penandatanganan lembar hasil interview secara digital.

---

## 📌 Deskripsi Proyek
Aplikasi ini dibangun menggunakan bahasa pemrograman **PHP** dengan arsitektur yang bersih, menggunakan **Bootstrap 5** untuk antarmuka yang responsif, serta diintegrasikan dengan pustaka JavaScript modern seperti **DataTables** untuk manajemen data berskala besar dan **Signature Pad** untuk keperluan tanda tangan digital. Aplikasi ini dijalankan pada lingkungan server lokal **Laragon**.

---

## 🚀 Fitur Utama & Progress Pengembangan

Berikut adalah status pemenuhan fungsionalitas sistem yang telah ditetapkan dalam spesifikasi proyek:

| No | Komponen / Fitur | Deskripsi Teknis | Status |
| :--- | :--- | :--- | :---: |
| 1 | **Autentikasi HRD** | Halaman masuk aman menggunakan session PHP. Dilengkapi *Bypass Mode* untuk akun `root`. | **100% Selesai** |
| 2 | **Sistem CRUD Pelamar** | Mengelola data inti (Nama, Posisi yang dilamar, Nilai Tes, Catatan, dan Status Seleksi). | **100% Selesai** |
| 3 | **Upload Multiple File** | Pelamar/HRD dapat mengunggah file CV, Portofolio, dan Sertifikat sekaligus dalam satu form. | **100% Selesai** |
| 4 | **Pencarian & DataTable** | Menampilkan data pelamar dengan fitur *instant search*, filter per posisi, dan auto-sorting berdasarkan nilai tertinggi. | **100% Selesai** |
| 5 | **Ekspor Laporan** | Integrasi tombol pencetakan laporan langsung ke format Microsoft Excel (`.xlsx`) dan Copy Data. | **100% Selesai** |
| 6 | **Canvas TTD Digital** | Fitur berbasis HTML5 Canvas bagi pewawancara untuk menandatangani hasil interview langsung via mouse/touchscreen. Ditransformasikan ke database dalam format *Base64*. | **100% Selesai** |
| 7 | **Multimedia & Animasi** | Pemutaran Video Resume (.mp4) pelamar di dalam modal, Video Profil Perusahaan di dashboard, dan animasi transisi warna status seleksi. | **100% Selesai** |
| 8 | **Penggunaan Modal** | Penggunaan popup Bootstrap Modal untuk form tambah data dan detail review berkas secara dinamis via *AJAX*. | **100% Selesai** |

---

## 📁 Struktur Direktori Proyek

```text
erecrutmen/
│
├── config/
│   └── database.php      # Konfigurasi gerbang koneksi basis data (IP: 127.0.0.1)
│
├── uploads/              # Direktori penyimpanan fisik berkas dokumen & video pelamar
│
├── index.php             # Halaman Login Tim HRD (Gerbang Autentikasi / Bypass)
├── dashboard.php         # Pusat Kendali Utama (DataTables, Video Korporat, & Modal)
├── logout.php            # Skrip penghancur session / keluar aplikasi
│
├── pelamar_add.php       # Pemroses data baru & upload massal berkas pelamar
├── pelamar_detail.php    # API Rendering data modal dinamis berbasis AJAX
├── pelamar_update.php    # Pemroses keputusan status, nilai, catatan, & string TTD Base64
└── README.md             # Dokumentasi dan Progress Proyek (File Ini)
