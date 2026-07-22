<div style="text-align: center; margin-bottom: 30px;">
  <img src="../public/images/logo-lfc.png" alt="LFC Logo" width="100" style="border-radius: 50%;">
  <h1 style="margin-top: 15px; color: #111827;">PT LFC Teknologi Indonesia</h1>
  <p style="color: #6b7280; margin-top: 5px; font-size: 16px;">Making Solutions Work</p>
</div>

# Manual Pengguna — Sales Pipeline + Quotation Generator

Dokumen ini adalah panduan lengkap untuk menggunakan aplikasi Sales Pipeline + Quotation Generator. Fokusnya pada alur kerja harian untuk Admin dan Sales.

## Ringkasan Fitur
- Manajemen Customer.
- Lead & Sales Pipeline dengan stage berurutan.
- Quotation dengan multi-item, perhitungan otomatis, PDF, dan email.
- Role-based access: Admin dan Sales.
- Activity log otomatis untuk create/update/delete customer, lead, quotation.
- Mata uang utama: Rupiah (IDR) dengan format Rp.

## Persiapan Awal
### 1) Jalankan Aplikasi (Local)
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan db:seed
php artisan serve
npm run dev
php artisan queue:work
```

### 2) Akun Default
Setelah `php artisan db:seed`, akun berikut tersedia:
- Admin: admin@example.com / password
- Sales: sales@example.com / password

Disarankan segera mengganti password melalui menu Users (Admin).
Catatan: Register dinonaktifkan; gunakan akun default atau minta Admin membuat user baru.

### 3) Email (Opsional)
Untuk fitur kirim quotation via email, pastikan konfigurasi SMTP di `.env` sudah benar:
- `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_ENCRYPTION`, `MAIL_FROM_ADDRESS`.

## Peran & Hak Akses
### Admin
- Akses penuh ke seluruh modul.
- Bisa menghapus lead apa pun dan quotation.
- Bisa mengelola user (CRUD).
- Dapat melakukan approval quotation (jika pending approval).

### Sales
- Akses modul Customer, Lead, Quotation.
- Tidak bisa menghapus quotation.
- Hanya bisa menghapus lead milik sendiri.

## Navigasi Utama
Menu yang tersedia setelah login:
- Dashboard
- Customers
- Leads
- Quotations
- Users (Admin saja)

## Dashboard
Halaman ringkasan analitik untuk Sales dan Admin.
- Kartu metrik: Total Leads, Total Quotations, Pipeline Value.
- Konversi: persentase Leads Won dan Quotation Accepted dari Sent.
- Grafik “Last 6 Months”: bar sederhana jumlah Leads dan Quotations per bulan.
- Tabel: Leads by Stage dan Quotations by Status (termasuk total rupiah).
- Sales Leaderboard: peringkat sales berdasarkan total pipeline.
- Top Customers: berdasarkan nilai pipeline dan penjualan (quotation Accepted).
- Recent Activities: 10 aktivitas terakhir dari activity_logs.

## Keamanan & Operasional
- Gunakan HTTPS saat live; sistem memaksa redirect ke HTTPS di production.
- Browser menerima header keamanan (X-Frame-Options, nosniff, Referrer-Policy, Permissions-Policy, HSTS pada HTTPS).
- Rate limit diterapkan untuk login (10/min) dan forgot/reset (5/min).
- Jika berada di balik proxy/load balancer, pastikan header X-Forwarded-Proto dikonfigurasi agar HTTPS terdeteksi benar.

## Modul Customer
### Membuat Customer
1. Buka menu Customers.
2. Klik Create Customer.
3. Isi data perusahaan, PIC, email, telepon, alamat, dan catatan.
4. Simpan.

### Melihat Detail Customer
Di detail customer akan terlihat daftar lead dan quotation terkait.

### Export / Import Customer (CSV)
- Export: Klik tombol "Export CSV" di halaman Customers. Sistem mengunduh file dengan kolom: company_name,pic_name,phone,email,address,notes.
- Import: Pilih file CSV dan klik "Import CSV". Sistem akan membuat/update berdasarkan email.

## Modul Lead & Pipeline
### Membuat Lead
1. Buka menu Leads.
2. Klik Create Lead.
3. Pilih customer.
4. Assign ke sales.
5. Pilih stage awal, isi potential value, catatan.
6. Simpan.

### Mengubah Stage
1. Buka detail lead.
2. Gunakan dropdown stage.
3. Pastikan stage mengikuti urutan yang valid.
4. Jika memilih Won atau Lost, alasan wajib diisi.

### Aktivitas Lead
Di detail lead, tambahkan activity log (note/meeting/call) untuk menjaga histori.

### Export / Import Leads (CSV)
- Export: Klik "Export CSV" di halaman Leads. Kolom: customer,assigned_to_email,stage,potential_value,closing_reason,notes.
- Import: Pilih file CSV dan klik "Import Leads CSV". Customer otomatis dibuat jika belum ada (minimal), assigned_to dipetakan dari email.

### Export / Import Pipeline (CSV)
- Export: Klik "Export Pipeline CSV" di halaman Pipeline (lead_id,customer,assigned_to_email,stage,potential_value).
- Import: Unggah CSV dengan kolom lead_id,stage,closing_reason. Reason wajib untuk Won/Lost. Baris tidak valid diabaikan.

## Modul Quotation
### Membuat Quotation
1. Buka menu Quotations.
2. Klik Create Quotation.
3. Pilih customer dan lead (opsional).
4. Isi valid_until, payment_term, delivery_estimate, remarks.
5. Simpan.

### Menambahkan Item
1. Buka detail quotation.
2. Isi item (product, qty, unit price, discount).
3. Klik Add Item.
4. Ulangi hingga semua item terisi.

### Kalkulasi Otomatis
Subtotal, total discount, tax, dan grand total dihitung otomatis dari item.
Diskon dihitung sebagai nominal rupiah.

### Download PDF
Di detail quotation, klik Download PDF.

### Kirim Email Quotation
1. Pastikan minimal 1 item.
2. Klik Send Quotation.
3. Sistem akan mengirim email ke customer melalui queue.

### Approval (Opsional)
Jika diskon melebihi threshold, status berubah menjadi Pending Approval.
- Admin bisa klik Approve & Send.

### Status Quotation
Alur status:
- Draft → Sent → Accepted/Rejected
- Pending Approval (jika diskon besar)

Accepted akan mengubah lead menjadi Won, Rejected menjadi Lost (alasan wajib).

## Filter & Pencarian
### Quotations
Di halaman list quotation, filter tersedia:
- By customer
- By status
- By date (from/to)

### Customers & Leads
Tersedia pencarian dasar sesuai tampilan list.

## Activity Log
Sistem mencatat create/update/delete untuk:
- Customer
- Lead
- Quotation

Log tersimpan di database untuk kebutuhan audit.

## Manajemen User (Admin)
1. Buka menu Users.
2. Klik Create User.
3. Isi name, email, role, dan password.
4. Simpan.

## Tips Penggunaan
- Gunakan lead stage untuk menjaga pipeline tetap akurat.
- Pastikan customer email valid sebelum mengirim quotation.
- Gunakan remarks untuk catatan syarat penawaran.
- Setelah quotation accepted/rejected, update lead otomatis dilakukan sistem.

## Troubleshooting
### Tidak bisa kirim email
- Periksa konfigurasi SMTP di `.env`.
- Cek log pengiriman di detail quotation (Email Logs).

### Tidak bisa menghapus lead
- Pastikan role admin atau lead milik sendiri (sales).

### PDF kosong atau format rusak
- Pastikan item quotation sudah terisi.
- Pastikan server sudah menjalankan composer dependencies.

---
Jika membutuhkan panduan tambahan atau workflow khusus, beri tahu kebutuhanmu.