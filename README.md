# Lab Sheet Pertemuan 14 - Design Pattern Dasar

- **Nama:** Okta Ramadhani
- **NIM:** 24.24.032095
- **Program Studi:** Pendidikan Teknologi Informasi
- **Fakultas:** Fakultas Bahasa Ilmu Pengetahuan dan Teknologi
- **Universitas:** Universitas Muhammadiyah Palangkaraya

## Analisis Singkat
- **Masalah 1 (Pembuatan objek notifikasi tersebar):** Menggunakan **Factory Pattern** (`NotifikasiFactory::buat()`) agar pemilihan `EmailNotifikasi` atau `WhatsAppNotifikasi` terpusat dan melempar `InvalidArgumentException` jika jenis tidak dikenal[span_2](start_span)[span_2](end_span)[span_3](start_span)[span_3](end_span). Dampaknya kode pemanggil lebih bersih dan mudah menambah kanal baru.
- **Masalah 2 (Perubahan rumus perhitungan nilai rapor):** Menggunakan **Strategy Pattern** (`StrategiNilai`, `RataRata`, `Berbobot`, dan `Rapor`) agar algoritma perhitungan dapat diganti tanpa mengubah kelas `Rapor`[span_4](start_span)[span_4](end_span)[span_5](start_span)[span_5](end_span). Dampaknya fleksibel terhadap perubahan kebijakan bobot penilaian.
