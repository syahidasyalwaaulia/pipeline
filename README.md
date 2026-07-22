<div style="text-align: center; margin-bottom: 30px;">
  <img src="public/images/logo-lfc.png" alt="LFC Logo" width="100" style="border-radius: 50%;">
  <h1 style="margin-top: 15px; color: #111827;">PT LFC Teknologi Indonesia</h1>
  <p style="color: #6b7280; margin-top: 5px; font-size: 16px;">Making Solutions Work</p>
</div>

# Sales Pipeline + Quotation Generator

Sistem manajemen penjualan berbasis Laravel untuk proses penjualan B2B end‑to‑end: dari generasi lead, pengelolaan pipeline, pembuatan quotation, hingga penutupan. Dirancang modular dan siap dikembangkan menjadi ERP tanpa refactoring besar.

## 📚 Daftar Isi
- [Gambaran Umum](#-gambaran-umum)
- [Arsitektur](#%EF%B8%8F-arsitektur)
- [Fitur Utama](#-fitur-utama)
- [Skema Database](#-skema-database)
  - [Entitas Utama](#entitas-utama)
  - [Relasi](#relasi)
- [Endpoint API](#-endpoint-api)
- [Alur Kerja Sistem](#-alur-kerja-sistem)
- [Aturan Bisnis](#-aturan-bisnis)
- [Ekspansi ERP](#-ekspansi-erp-mendatang)
- [Persyaratan Non-Fungsional](#-persyaratan-non-fungsional)
- [Keamanan](#%EF%B8%8F-fitur-keamanan)
- [Setup Pengembangan](#-setup-pengembangan)
- [Pengujian](#-pengujian)
- [Dokumentasi](#-dokumentasi)
- [Berkontribusi](#-berkontribusi)
- [Lisensi](#-lisensi)
- [Dukungan](#-dukungan)

## 🎯 Gambaran Umum
- Mendukung siklus penjualan B2B lengkap dengan kontrol akses berbasis peran.
- Workflow jelas dari lead ke quotation hingga penutupan (Won/Lost).
- Integrasi PDF dan email untuk distribusi quotation profesional.
- Siap ekspansi ke modul ERP: Sales Order, DO, Billing, Inventory, Procurement.
- Mata uang utama: Rupiah (IDR) dengan format Rp.

## 🏗️ Arsitektur
- Platform: Laravel (Monolith Modular)
- Database: MySQL
- PDF: Laravel DOMPDF/Snappy
- Email: Laravel Mail (SMTP) dengan queue
- Autentikasi & Akses: Laravel Auth + Role/Policy

## 🚀 Fitur Utama
- Manajemen Customer: CRUD, validasi email unik, detail dengan riwayat lead/quotation, filter.
- Lead & Pipeline: tampilan Kanban, progression berurutan, assignment ke sales, activity log, filter, alasan closing.
- Quotation: nomor otomatis (QTN‑YYYYMM‑XXXX) dengan sequence concurrency‑safe, multi item dengan perhitungan, status workflow, PDF templated, kirim email ter‑queue, auto‑update lead saat accepted/rejected.
- User & Role: Admin (akses penuh, override), Sales (akses terbatas), policy per model, audit tindakan sensitif.
- Import/Export CSV: Customers & Leads, serta Export/Import Pipeline untuk update stage massal.

## 📊 Dashboard
- Metrik inti: Total Leads, Total Quotations, Pipeline Value.
- Konversi: Leads Won Rate dan Quotation Acceptance Rate.
- Grafik tren 6 bulan: jumlah Leads dan Quotations.
- Tabel ringkas: Leads by Stage dan Quotations by Status (total rupiah).
- Analitik Sales: Sales Leaderboard berdasarkan pipeline; Top Customers (pipeline & sales Accepted).
- Aktivitas terbaru: daftar 10 activity logs terakhir.

## 📊 Skema Database

### Entitas Utama

#### Users
```sql
users {
  id bigint PK
  name varchar(150)
  email varchar(150) UNIQUE
  password varchar(255)
  role enum('admin', 'sales')
  created_at timestamp
  updated_at timestamp
}
```

#### Customers
```sql
customers {
  id bigint PK
  company_name varchar(200)
  pic_name varchar(150)
  phone varchar(50)
  email varchar(150)
  address text
  notes text NULL
  created_at timestamp
  updated_at timestamp
}
```

#### Leads
```sql
leads {
  id bigint PK
  customer_id bigint FK
  assigned_to bigint FK
  stage enum('initial_contact', 'needs_analysis', 'budgetary_check', 'quotation_sent', 'negotiation', 'won', 'lost')
  potential_value decimal(15,2)
  closing_reason text NULL
  notes text
  created_at timestamp
  updated_at timestamp
}
```

#### Quotations
```sql
quotations {
  id bigint PK
  quotation_number varchar(50) UNIQUE
  customer_id bigint FK
  lead_id bigint FK NULL
  created_by bigint FK
  status enum('draft', 'sent', 'pending_approval', 'accepted', 'rejected')
  valid_until date
  payment_term varchar(50)
  delivery_estimate varchar(100)
  remarks text
  subtotal decimal(15,2)
  discount_total decimal(15,2)
  tax_total decimal(15,2)
  grand_total decimal(15,2)
  created_at timestamp
  updated_at timestamp
}
```

#### Quotation Items
```sql
quotation_items {
  id bigint PK
  quotation_id bigint FK
  product_name varchar(150)
  description text NULL
  qty int
  unit_price decimal(15,2)
  discount decimal(15,2)
  total decimal(15,2)
  created_at timestamp
  updated_at timestamp
}
```

### Relasi
- Users → Leads (assigned_to), Activities, Quotations (created_by)
- Customers → Leads, Quotations (1:N)
- Leads → Activities, Quotations (1:N)
- Quotations → Items, Approvals, Email Logs (1:N)

## 🔧 Endpoint API

### Customer
```http
GET    /customers
POST   /customers
PUT    /customers/{id}
DELETE /customers/{id}
GET    /customers/export
POST   /customers/import
```

### Lead
```http
GET    /leads
POST   /leads
PUT    /leads/{id}
PATCH  /leads/{id}/stage
GET    /leads/export
POST   /leads/import
GET    /pipeline/export
POST   /pipeline/import
```

### Quotation
```http
GET    /quotations
POST   /quotations
PUT    /quotations/{id}
POST   /quotations/{id}/send
POST   /quotations/{id}/accept
POST   /quotations/{id}/reject
```

## 🏭 Alur Kerja Sistem

### Alur Lead → Quotation
1. Sales membuat lead terkait customer.
2. Lead bergerak melalui stage pipeline secara berurutan.
3. Buat quotation pada stage "Quotation Sent".
4. Generate PDF dan kirim ke customer.
5. Perbarui status quotation sesuai respons customer.

### Alur Quotation → Penutupan
- Diterima: quotation → Accepted, lead → Won.
- Ditolak: quotation → Rejected, lead → Lost (dengan alasan).

## 📋 Aturan Bisnis

### Manajemen Lead
- Setiap lead harus terkait satu customer.
- Stage harus berurutan (Admin dapat override).
- Penutupan wajib alasan (Won/Lost).
- Hanya Admin yang boleh skip stage.

### Aturan Quotation
- Minimal 1 item per quotation.
- Diskon item adalah nominal rupiah (bukan persen).
- Accepted → lead otomatis menjadi "Won".
- Rejected → lead otomatis menjadi "Lost" dengan alasan.
- Approval dapat dipicu threshold diskon/margin (opsional).

## 🔄 Ekspansi ERP Mendatang
- Sales Order: referensi utama ke quotation.id.
- Delivery Order: terhubung ke sales order.
- Invoice & Payment: sistem billing terintegrasi.
- Manajemen Inventory: pelacakan & reservasi stok.
+- Procurement: otomatisasi purchase order.
+- Dashboard AR: manajemen piutang usaha.
Semua tanpa perlu refactoring database besar.

## 📈 Persyaratan Non-Fungsional
- Performa: waktu respons <300ms untuk endpoint utama.
- Keandalan: konsistensi data antar modul.
- Skalabilitas: siap modul sales order & inventory.
- Auditabilitas: pencatatan perubahan sensitif.
- Maintainability: batasan modular yang jelas.

## 🛡️ Fitur Keamanan
- Kontrol akses berbasis role.
- Policy per model untuk izin granular.
- Audit trail untuk tindakan sensitif.
- Penanganan password yang aman.
- Validasi dan sanitasi input.
- Hardening produksi:
  - HTTP Security Headers (X-Frame-Options DENY, X-Content-Type-Options nosniff, Referrer-Policy no-referrer, Permissions-Policy minimal, HSTS pada koneksi HTTPS).
  - Pemaksaan HTTPS di environment production (redirect 301).
  - Rate limiting untuk endpoint autentikasi (login: 10/min, forgot/reset: 5/min).

## 📝 Setup Pengembangan

```bash
# Clone repository
git clone [repository-url]
cd sales-pipeline-quotation-generator

# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Setup database
php artisan migrate
php artisan db:seed

# Start development server
php artisan serve
npm run dev

# Jalankan queue (opsional, untuk email ter‑queue)
php artisan queue:work
```

Catatan Autentikasi:
- Register dinonaktifkan; gunakan akun hasil seeding atau minta Admin membuat user melalui menu Users.
- Halaman index diarahkan ke /login untuk mempercepat akses autentikasi.
## 🧪 Pengujian

```bash
# Jalankan semua test
php artisan test

# Jalankan test suite tertentu
php artisan test --testsuite=Feature
php artisan test --testsuite=Unit
```

## 📚 Dokumentasi
- [Dokumen Persyaratan Produk](PRD.md)
- [Diagram Relasi Entitas](ERD.md)
- [Spesifikasi Fitur](Feature-Specification.md)
- [Pembagian Tugas](Task-Breakdown.md)

## 🤝 Berkontribusi
1. Fork repository
2. Buat branch fitur (`git checkout -b feature/amazing-feature`)
3. Commit perubahan (`git commit -m 'Add amazing feature'`)
4. Push ke branch (`git push origin feature/amazing-feature`)
5. Buka Pull Request

## 📄 Lisensi
Proyek dilisensikan di bawah MIT License — lihat file LICENSE.

## 🆘 Dukungan
- Buat issue di repository
- Hubungi tim pengembang
- Periksa dokumentasi

---
Dibangun dengan ❤️ untuk manajemen penjualan B2B yang scalable
