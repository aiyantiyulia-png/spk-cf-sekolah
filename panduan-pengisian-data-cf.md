# Panduan Mengisi Data Sistem CF Penjurusan Siswa

## 0. Dua Tipe Pertanyaan — Pahami Ini Dulu Sebelum Membuat Pertanyaan Apapun

Sistem sekarang mendukung **2 tipe pertanyaan**, dan cara isi bobotnya **berbeda total**.

### Tipe A — `category` (Kategori/Fakta)
Dipakai untuk pilihan jawaban yang secara alami berbeda kondisi/fakta (rentang nilai rapor, tingkat penghasilan, jenis minat, dll).
→ **Setiap pilihan jawaban punya bobot MB/MD sendiri-sendiri** ke tiap rekomendasi, diatur di menu **"Atur Bobot & Alasan"** per pilihan jawaban.

### Tipe B — `likert` (Skala Setuju/Tidak Setuju)
Dipakai untuk pertanyaan pernyataan gaya psikotes (Sangat Setuju s/d Sangat Tidak Setuju).
→ **Bobot MB/MD cukup diisi SEKALI untuk seluruh pertanyaan**, di menu **"Atur Bobot CF Pertanyaan Ini"**, karena semua pilihan jawaban merujuk ke pernyataan yang sama, cuma beda tingkat keyakinan.
→ Tiap pilihan jawaban cukup diisi **Nilai CF User** (0-1), pakai standar berikut supaya konsisten:

| Pilihan Jawaban | Nilai CF User |
|---|---|
| Sangat Setuju | 1.00 |
| Setuju | 0.75 |
| Netral | 0.50 |
| Tidak Setuju | 0.25 |
| Sangat Tidak Setuju | 0.00 |

**Rumus di baliknya (otomatis dihitung sistem):**
```
CF akhir jawaban = (MB pertanyaan − MD pertanyaan) × Nilai CF User pilihan yang dipilih
```

---

## 1. Ingat Dulu Alur Datanya (Untuk Tipe Category)

```
PERTANYAAN (Criterion, tipe: category)
   └── PILIHAN JAWABAN 1 (CriterionValue)
          ├── Bobot ke Bekerja   (MB, MD, Alasan)
          ├── Bobot ke Kuliah    (MB, MD, Alasan)
          └── Bobot ke Wirausaha (MB, MD, Alasan)
   └── PILIHAN JAWABAN 2 (CriterionValue)
          └── ... (pola sama)
```

**Jadi setiap 1 pilihan jawaban butuh 3 baris bobot** — satu untuk tiap rekomendasi. Contoh: pertanyaan "Nilai Rata-rata Rapor" dengan 3 pilihan (Tinggi/Sedang/Rendah) → totalnya **9 baris bobot**.

### Alur untuk Tipe Likert (Jauh Lebih Ringkas)

```
PERTANYAAN (Criterion, tipe: likert)
   ├── Bobot ke Bekerja/Kuliah/Wirausaha  ← cukup 1x untuk seluruh pertanyaan
   └── Pilihan Jawaban (Sangat Setuju s/d Sangat Tidak Setuju)
          → tiap pilihan cukup diisi 1 angka: Nilai CF User
```

1 pertanyaan Likert dengan 5 pilihan hanya butuh **3 baris bobot pertanyaan + 5 angka CF User** (yang bisa dipakai berulang di semua pertanyaan Likert lain).

---

## 2. Apa itu MB dan MD (Cara Berpikir Praktis)

Lupakan dulu istilah rumit — pakai cara berpikir sederhana ini setiap kali mengisi:

> **MB (Measure of Belief)** = "Seberapa yakin jawaban ini **mendukung** rekomendasi ini?" (0.0 - 1.0)
> **MD (Measure of Disbelief)** = "Seberapa yakin jawaban ini **menolak** rekomendasi ini?" (0.0 - 1.0)

**Panduan angka cepat (rule of thumb):**

| Situasi | MB | MD |
|---|---|---|
| Jawaban ini **sangat mendukung** rekomendasi ini | 0.7 - 0.9 | 0.0 - 0.1 |
| Jawaban ini **cukup mendukung** | 0.4 - 0.6 | 0.1 - 0.2 |
| Jawaban ini **netral/tidak terlalu berhubungan** | 0.1 - 0.3 | 0.1 - 0.3 |
| Jawaban ini **cukup menolak** | 0.1 - 0.2 | 0.4 - 0.6 |
| Jawaban ini **sangat menolak/bertentangan** | 0.0 - 0.1 | 0.7 - 0.9 |

**Trik supaya tidak bingung:** untuk 1 pilihan jawaban, bayangkan total "kecondongan" ke 3 rekomendasi itu seperti membagi 100% perhatian. Kalau jawabannya jelas-jelas condong ke satu arah (misal "Saya ingin langsung bekerja setelah lulus"), maka:
- Bekerja → MB tinggi (0.8), MD rendah (0.1)
- Kuliah → MB rendah (0.1-0.2), MD tinggi (0.5-0.6)
- Wirausaha → MB sedang (0.2-0.3), MD sedang (0.3)

Kalau jawabannya **netral** (misal "Nilai Bahasa Indonesia: 75-80" — tidak terlalu menentukan arah), boleh isi MB dan MD kecil-kecil semua di ketiga rekomendasi (0.1-0.2), efeknya jadi minim ke hasil akhir — itu wajar dan benar.

**Tidak perlu isi bobot untuk kombinasi yang tidak relevan** — kalau memang jawaban itu betul-betul tidak berhubungan dengan salah satu rekomendasi, boleh isi MB=0, MD=0 saja untuk rekomendasi itu.

---

## 3. Kategori Pertanyaan & Contoh Pola Bobotnya

Kamu sudah punya 3 kategori (`criterion_categories`). Berikut pola umum tiap kategori supaya ada patokan:

### A. Kategori "Nilai Mata Pelajaran"
Biasanya berupa rentang nilai. Pola umum:
- Nilai tinggi → condong ke **Kuliah**
- Nilai rendah → condong ke **Bekerja** atau **Wirausaha** (tergantung mata pelajarannya)

Tapi ini **tidak mutlak** — nilai mapel produktif/kejuruan (misal nilai praktik) yang tinggi justru bisa condong ke **Bekerja** atau **Wirausaha**, bukan Kuliah. Sesuaikan dengan konteks mapelnya.

### B. Kategori "Minat"
Ini biasanya paling **jelas dan kuat** arahnya, karena minat langsung menyatakan preferensi siswa. Pola umum: satu pilihan jawaban akan punya MB sangat tinggi (0.8-0.9) ke SATU rekomendasi yang sesuai, dan rendah ke dua lainnya.

### C. Kategori "Faktor Eksternal"
Ini yang paling perlu hati-hati secara etis — jangan sampai "kondisi ekonomi kurang mampu" terkesan **memaksa** siswa ke satu arah tertentu. Sebaiknya:
- Beri bobot sedang (0.5-0.6), bukan ekstrem (0.9), supaya faktor ini jadi **pertimbangan**, bukan **penentu mutlak**.
- Pastikan reasoning-nya disampaikan dengan halus dan tidak terkesan menghakimi.

---

## 4. Cara Menulis Reasoning (Alasan) yang Baik

Reasoning ini yang membuat hasil akhir terasa personal, bukan template kaku. Berdasarkan masukanmu sebelumnya, ini perbaikannya:

**❌ Terlalu umum (hindari):**
> "Dari jawabanmu, kamu cocok untuk melanjutkan kuliah."

**✅ Spesifik, merujuk ke pertanyaannya:**
> "Nilai rata-rata rapormu yang konsisten di atas 85 menunjukkan kamu terbiasa memahami materi secara mendalam, bukan sekadar menghafal — kebiasaan ini akan sangat membantu saat menghadapi materi kuliah yang lebih kompleks."

**Pola menulis reasoning yang baik:**
1. **Sebut ulang konteks jawabannya** secara spesifik (bukan "jawabanmu", tapi "nilai rapormu yang tinggi di...", "caramu menjawab soal tentang...")
2. **Jelaskan kenapa itu relevan** ke rekomendasi ini
3. **Opsional:** kasih sedikit dampak/manfaat ke depan

**Catatan penting:** reasoning ditulis **per kombinasi jawaban + rekomendasi**, jadi 1 pilihan jawaban punya sampai 3 versi reasoning berbeda (satu untuk tiap rekomendasi) — **tapi kamu HANYA WAJIB isi reasoning untuk kombinasi yang MB-nya tinggi/relevan**. Kalau MB rendah/tidak relevan, reasoning boleh dikosongkan karena tidak akan pernah dipakai (ingat di `NarrativeEngine`, hanya rekomendasi teratas yang diambil reasoning-nya, dan diambil dari cf_rule dengan MB-MD tertinggi).

---

## 5. Cara Kerja Narrative Template (Pembuka & Penutup)

Ini terpisah dari reasoning. Bedanya:

| | Reasoning (`cf_rules`) | Narrative Template |
|---|---|---|
| Sifat | Spesifik per jawaban | Generik, bisa dipakai berulang |
| Isi | "Alasan konkret kenapa cocok" | "Kalimat pembuka/penutup pemanis" |
| Jumlah ideal | 1 per kombinasi relevan | 3-5 variasi per rekomendasi (supaya tidak monoton karena diacak) |

**Cara kerja saat digabung** (ingat dari `NarrativeEngine.php`):
```
[Pembuka - dipilih acak]
+
[Reasoning 1] + [Reasoning 2] + [Reasoning 3]  (dari 3 jawaban paling berpengaruh)
+
[Penutup - dipilih acak]
```

**Saran jumlah minimal yang perlu kamu isi di awal:**
- 3 kalimat pembuka **per rekomendasi** (jadi 9 total) + boleh tambah beberapa yang umum (`recommendation_id = null`)
- 2-3 kalimat penutup umum (tidak perlu spesifik per rekomendasi, supaya lebih efisien)

---

## 6. Checklist Praktis: Menambah 1 Pertanyaan Baru dari Nol

### Jalur A — Tipe `category` (Kategori/Fakta)

- [ ] **1.** Tentukan kategorinya (Nilai / Minat / Faktor Eksternal)
- [ ] **2.** Tulis isi pertanyaan & pilihan jawabannya (rentang nilai, kondisi, dll)
- [ ] **3.** Buat lewat **Admin → Levels → Tambah Pertanyaan**, pilih Tipe = **"Kategori/Fakta"**
- [ ] **4.** Tambahkan semua pilihan jawabannya
- [ ] **5.** Untuk **setiap pilihan jawaban**, klik **"Atur Bobot & Alasan"**, isi MB & MD ke Bekerja/Kuliah/Wirausaha, reasoning hanya di kombinasi yang relevan
- [ ] **6.** Ulangi langkah 5 untuk semua pilihan jawaban
- [ ] **7.** Cek status di **Admin → CF Rules**, pastikan semua berstatus "Sudah Diatur"

### Jalur B — Tipe `likert` (Skala Setuju/Tidak Setuju)

- [ ] **1.** Tentukan kategorinya
- [ ] **2.** Tulis pernyataan gaya psikotes, contoh: *"Saya lebih senang memecahkan masalah teori dibanding praktik langsung"*
- [ ] **3.** Buat lewat **Admin → Levels → Tambah Pertanyaan**, pilih Tipe = **"Skala Likert"**
- [ ] **4.** Tambahkan pilihan standar: Sangat Setuju, Setuju, Netral, Tidak Setuju, Sangat Tidak Setuju
- [ ] **5.** Klik **"Atur Bobot CF Pertanyaan Ini"** — isi MB & MD ke Bekerja/Kuliah/Wirausaha **1 kali saja**, plus reasoning-nya
- [ ] **6.** Untuk setiap pilihan jawaban, isi **Nilai CF User** memakai tabel standar Bagian 0
- [ ] **7.** Selesai — tidak perlu buka menu CF Rules per pilihan untuk tipe ini

---

## 7. Saran Praktis: Kerjakan di Excel/Spreadsheet Dulu

Karena akan ada banyak pertanyaan (target ~50), **jangan langsung isi lewat form satu-satu** tanpa rencana — akan sangat mudah bingung dan lelah. Cara paling efisien:

1. Buat tabel di Excel/Google Sheets dulu dengan kolom:
   `No | Kategori | Pertanyaan | Pilihan Jawaban | MB-Bekerja | MD-Bekerja | MB-Kuliah | MD-Kuliah | MB-Wirausaha | MD-Wirausaha | Reasoning (kalau relevan)`
2. Diskusikan dan isi tabel ini bersama **guru BK asli** (karena merekalah yang paling tahu bobot & alasan yang tepat secara psikologis dan kondisi sekolah kamu) — kamu sebagai pembuat sistem cukup menyediakan template ini untuk diisi bersama.
3. Setelah tabel di Excel sudah fix dan disetujui, baru pindahkan satu-satu ke dashboard admin sesuai checklist di atas.

Cara ini akan jauh mengurangi rasa "pusing", karena proses **mikirnya di Excel** (bisa direvisi bebas, gampang dilihat semua sekaligus), sedangkan proses **input ke web tinggal salin data yang sudah matang**.

---

## 8. Ringkasan Super Singkat (Kalau Lupa Semua Lagi)

1. **Tentukan tipe pertanyaan dulu**: `category` (fakta/kondisi berbeda) atau `likert` (skala setuju-tidak setuju)
2. Tipe `category` → bobot MB/MD diisi **per pilihan jawaban**
3. Tipe `likert` → bobot MB/MD diisi **1x per pertanyaan**, pilihan jawaban cukup Nilai CF User
4. MB tinggi = mendukung, MD tinggi = menolak
5. Isi reasoning hanya di kombinasi yang benar-benar relevan
6. Narrative Template cuma pembuka/penutup pemanis, terpisah dari reasoning, dan diacak
7. Rencanakan di Excel dulu bareng guru BK (tandai kolom Tipe: Likert/Category), baru input ke web
