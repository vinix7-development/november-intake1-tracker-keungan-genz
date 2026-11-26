# PRD: Web-App Tracker Keuangan Pribadi dan Pencegahan Utang Paylater Gen Z yang Digamifikasi
Status: **DRAF v0.1**, untuk didiskusikan

## 1. Latar belakang
Paylater mudah diakses Gen Z dan sering dipakai untuk belanja impulsif. Cicilan dari beberapa
aplikasi menumpuk tanpa disadari, lalu muncul telat bayar dan denda. Aplikasi pencatat
keuangan umumnya tidak memberi perhatian khusus pada cicilan paylater dan terasa membosankan.

## 2. Tujuan
- Pengguna tahu total cicilan paylater aktif dan jatuh temponya dalam satu layar.
- Ada peringatan sebelum rasio cicilan melewati batas aman.
- Kebiasaan baik (mencatat rutin, bulan tanpa paylater baru, menabung) diberi penghargaan.

## 3. Pengguna
Mahasiswa & pekerja muda usia 18–27 tahun dengan pemasukan bulanan (uang saku/gaji) dan minimal 1 akun paylater.

## 4. Ruang lingkup MVP
| # | Fitur | User story |
|---|---|---|
| F1 | Catat transaksi | Saya mencatat pemasukan/pengeluaran dengan kategori dalam < 10 detik |
| F2 | Anggaran bulanan | Saya menetapkan batas per kategori dan melihat sisa |
| F3 | Tracker paylater | Saya mencatat pembelian paylater (penyedia, total, tenor, cicilan/bulan, jatuh tempo) |
| F4 | Rasio & peringatan | Saya melihat % cicilan terhadap pemasukan; warna hijau/kuning/merah |
| F5 | Simulasi "sebelum checkout" | Saya memasukkan rencana belanja paylater dan melihat dampaknya ke rasio & sisa uang bulanan |
| F6 | Gamifikasi | Saya mendapat XP & badge: streak mencatat, "bulan bebas paylater baru", target tabungan tercapai |
| F7 | Dasbor | Ringkasan bulan ini, cicilan jatuh tempo 7 hari ke depan, tren 6 bulan |

**Di luar lingkup:** koneksi ke rekening/e-wallet/paylater, rekomendasi investasi, fitur sosial/leaderboard publik.

## 5. Aturan bisnis (usulan)
- `debt_ratio = total cicilan bulan ini / pemasukan bulan ini`
  - Hijau < 20%, Kuning 20–30%, Merah > 30% (ambang bisa diatur, perlu disepakati).
- Gamifikasi **tidak** memberi poin untuk penggunaan paylater dalam bentuk apa pun.
- Badge "Lunas!" saat satu paylater selesai dibayar penuh.

## 6. Kebutuhan non-fungsional
- Privasi: password di-hash, data hanya milik user, opsi hapus akun & data.
- Mobile-first; input transaksi cepat.
- Disclaimer: aplikasi edukasi, bukan penasihat keuangan.

## 7. Pertanyaan untuk diskusi
1. Ambang rasio 20/30%: perlu rujukan literatur atau cukup bisa diatur pengguna?
2. Pembayaran cicilan dicatat manual tiap bulan, atau otomatis dianggap terbayar?
3. Perlu mode "tujuan tabungan" di MVP atau fase 2?

## 8. Relasi antar tabel (ERD)
Skema lengkap ada di `db/schema.sql`.

```mermaid
erDiagram
    USERS |o--o{ CATEGORIES : "membuat"
    USERS ||--o{ TRANSACTIONS : "mencatat"
    CATEGORIES ||--o{ TRANSACTIONS : "mengelompokkan"
    USERS ||--o{ BUDGETS : "menetapkan"
    CATEGORIES ||--o{ BUDGETS : "dibatasi"
    USERS ||--o{ PAYLATER_LOANS : "punya"
    PAYLATER_LOANS ||--|{ PAYLATER_INSTALLMENTS : "dicicil"
    USERS ||--o{ ACHIEVEMENTS : "meraih"

```

| Relasi | Kardinalitas | Foreign key | Keterangan |
|---|---|---|---|
| users → categories | 1 : N (opsional) | `categories.user_id` | `NULL` = kategori bawaan untuk semua pengguna |
| users → transactions | 1 : N | `transactions.user_id` (CASCADE) | Semua query wajib difilter pemilik |
| categories → transactions | 1 : N | `transactions.category_id` | Setiap transaksi punya satu kategori |
| users / categories → budgets | 1 : N | `budgets.user_id`, `budgets.category_id` | Satu anggaran per kategori per bulan: `UNIQUE (user_id, category_id, month)` |
| users → paylater_loans | 1 : N | `paylater_loans.user_id` (CASCADE) | Data paylater diisi manual |
| paylater_loans → paylater_installments | 1 : N (minimal 1) | `paylater_installments.loan_id` (CASCADE) | Jadwal cicilan dibuat otomatis sebanyak `tenor_months` |
| users → achievements | 1 : N | `achievements.user_id` (CASCADE) | Badge & XP |

`achievements.ref_id` adalah referensi tanpa foreign key (mis. ke `paylater_loans.id` untuk badge "Lunas!"), karena jenis rujukannya bisa berbeda per badge.

