<div style="text-align: center; margin-bottom: 30px;">
  <img src="../public/images/logo-lfc.png" alt="LFC Logo" width="100" style="border-radius: 50%;">
  <h1 style="margin-top: 15px; color: #111827;">PT LFC Teknologi Indonesia</h1>
  <p style="color: #6b7280; margin-top: 5px; font-size: 16px;">Making Solutions Work</p>
</div>

# Feature Specification

Modul: Sales Pipeline + Quotation Generator  
Database: MySQL  
Dokumen ini merinci fitur dan aturan bisnis yang konsisten dengan README, PRD, dan ERD.

## 📚 Daftar Isi
- [Ringkasan](#-ringkasan)
- [Customer Management](#-customer-management)
- [Lead & Sales Pipeline](#-lead--sales-pipeline)
- [Quotation Generator](#-quotation-generator)
- [User & Role Management](#-user--role-management)
- [Referensi Data Model](#-referensi-data-model)
- [Alur Proses](#-alur-proses)

## 🎯 Ringkasan
- Fokus pada siklus penjualan B2B: customer → lead → quotation → closing.
- Status dan aturan bisnis mengikuti PRD.
- Data model utama mengikuti ERD.
- Mata uang: Rupiah (IDR) menggunakan format "Rp " tanpa desimal.

## 👤 Customer Management
**Fitur**
- Create, Edit, Delete customer.
- View customer list dan detail.
- Filter: name, email, PIC.
- Export CSV (daftar customer) dan Import CSV (buat/update berdasarkan email).
- Customer detail menampilkan quotation list dan lead list.

**Input Minimum**
- company_name, pic_name, phone, email, address, notes

**Validasi**
- company_name wajib.
- email unik (opsional sesuai kebutuhan).

**Aturan Bisnis**
- Customer adalah master data; lead dan quotation selalu mengacu ke customer.

## 🧭 Lead & Sales Pipeline
**Fitur**
- Create lead.
- Assign lead ke sales.
- Pipeline Kanban view.
- Move lead ke next stage.
- Notes & activity log.
- Filtering berdasarkan stage, sales, date.
- Export/Import CSV untuk Leads.
- Export/Import Pipeline CSV untuk update stage massal dengan kolom: lead_id, stage, closing_reason.

**Input**
- customer_id, assigned_to, stage, notes

**Stage**
- Initial Contact → Needs Analysis → Budgetary Check → Quotation Sent → Negotiation → Closing (Won/Lost)

**Aturan Bisnis**
- Lead wajib terkait satu customer.
- Perpindahan stage harus berurutan (kecuali Admin).
- Closing membutuhkan reason (Won/Lost). Sistem otomatis mengisi reason saat quotation Accepted.
- Import Pipeline: reason wajib saat stage Lost/Won; baris tidak valid diabaikan.

## 📊 Dashboard & Reporting
**Tujuan**
- Memberikan ringkasan analitik yang berguna bagi sales dan admin dalam satu halaman.

**Konten Dashboard**
- Kartu metrik: Total Leads, Total Quotations, Pipeline Value.
- Konversi: Leads Won Rate, Quotation Acceptance Rate.
- Grafik tren 6 bulan: jumlah Leads dan Quotations (bar sederhana).
- Tabel: Leads by Stage dan Quotations by Status (termasuk total rupiah).
- Leaderboard: Total pipeline per sales.
- Top Customers: berdasarkan nilai pipeline dan penjualan (quotation Accepted).
- Recent Activities: 10 aktivitas terakhir dari activity_logs.

**Catatan**
- Semua angka rupiah ditampilkan dengan format "Rp " tanpa desimal.

## 🧾 Quotation Generator
**Fitur**
- Create quotation dari customer/lead.
- Add quotation item.
- Update quotation.
- Status workflow: Draft → Sent → Accepted/Rejected.
- Pending Approval (opsional).
- PDF generator dengan template perusahaan.
- Kirim quotation via email (queued untuk produksi).
- Activity log quotation.
- Auto‑number: QTN‑{YEAR}{MONTH}-{RUNNING} dengan sequence concurrency‑safe.

**Input Quotation**
- customer_id, lead_id, valid_until, payment_term, delivery_estimate, remarks

**Input Item**
- product_name, description, qty, unit_price, discount

**Aturan Bisnis**
- Minimal 1 item per quotation.
- Diskon per item adalah nominal rupiah (bukan persen).
- Accepted → lead otomatis menjadi Won.
- Rejected → lead otomatis menjadi Lost (wajib reason).

## 👥 User & Role Management
**Roles**
- Admin: full access, override approval.
- Sales: akses modul Sales dan Quotation.

**Fitur**
- Admin create user (name, email, role).
- Policy‑based access per model.
- Audit trail tindakan penting:
  - Quotation Created
  - Quotation Sent
  - Quotation Accepted
  - Pipeline Stage Updated
  - User Login
- Register dinonaktifkan; akun dibuat via Admin (menu Users) atau seeding.

## 🔐 Security & Hardening
**Headers**
- X-Frame-Options: DENY; X-Content-Type-Options: nosniff; Referrer-Policy: no-referrer; Permissions-Policy: minimal.
- HSTS aktif pada koneksi HTTPS.

**Transport**
- Force HTTPS di environment production (redirect 301).

**Rate Limiting**
- Login: throttle 10 per menit.
- Forgot/Reset Password: throttle 5 per menit.

## 🧩 Referensi Data Model
Untuk detail skema, relasi, dan entitas opsional:
- Lihat [ERD.md](ERD.md)

## 🏭 Alur Proses

### Lead → Quotation → Closing
1. Sales create lead.
2. Lead bergerak stage hingga "Quotation Sent".
3. Quotation dibuat, item ditambahkan, dan PDF digenerate.
4. Quotation dikirim ke customer.
5. Jika accepted → lead jadi Won; jika rejected → lead jadi Lost.

### Pipeline Kanban
Initial Contact → Needs Analysis → Budgetary Check → Quotation Sent → Negotiation → Closing (Won/Lost)

### Quotation Internal
Draft → Sent → Accepted  
Draft → Sent → Rejected  
Draft → Sent → Pending Approval (opsional)
