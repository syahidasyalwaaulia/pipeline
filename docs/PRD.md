<div style="text-align: center; margin-bottom: 30px;">
  <img src="../public/images/logo-lfc.png" alt="LFC Logo" width="100" style="border-radius: 50%;">
  <h1 style="margin-top: 15px; color: #111827;">PT LFC Teknologi Indonesia</h1>
  <p style="color: #6b7280; margin-top: 5px; font-size: 16px;">Making Solutions Work</p>
</div>

# Product Requirements Document (PRD)

Module: Sales Pipeline + Quotation Generator  
Scope: Modul inti domain Sales yang siap dikembangkan menjadi ERP tanpa refactor besar.  
Platform: Laravel (Monolith Modular)  
Database: MySQL  
Users: Admin, Sales  
Tujuan: Sistem pipeline + quotation yang berdiri sendiri dan kompatibel dengan ekspansi ke Sales Order, Delivery, Inventory, Invoice, dan Payment.

## 📚 Daftar Isi
- [Gambaran Umum](#-gambaran-umum)
- [Problem Statement](#-problem-statement)
- [Goals](#-goals)
- [Non-Goals](#-non-goals)
- [User Roles & Permissions](#-user-roles--permissions)
- [Fitur Utama](#-fitur-utama)
  - [Customer Management](#customer-management)
  - [Lead & Sales Pipeline](#lead--sales-pipeline)
  - [Quotation Generator](#quotation-generator)
  - [Integration Rules (Future ERP)](#integration-rules-future-erp)
- [System Workflow](#-system-workflow)
- [Data Model (High-Level ERD)](#-data-model-high-level-erd)
- [APIs / Endpoints (High-Level)](#-apis--endpoints-high-level)
- [Technical Requirements](#-technical-requirements)
- [Non-Functional Requirements](#-non-functional-requirements)
- [Future Expansion](#-future-expansion)

## 🎯 Gambaran Umum
PRD ini mendefinisikan kebutuhan modul Sales Pipeline + Quotation Generator untuk mengelola proses penjualan B2B secara terstruktur dari lead hingga quotation, dengan arsitektur modular yang konsisten dengan README.
Mata uang utama: Rupiah (IDR) dengan format "Rp ".
Mata uang utama: Rupiah (IDR) dengan format "Rp ".
Autentikasi: Register dinonaktifkan; akun dibuat via Admin (menu Users) atau seeding.

## 📊 Dashboard
### Tujuan
- Menyediakan ringkasan analitik yang membantu pengambilan keputusan cepat bagi sales dan admin.

### Konten
- Kartu metrik: Total Leads, Total Quotations, Pipeline Value.
- Konversi: Leads Won Rate dan Quotation Acceptance Rate.
- Grafik tren 6 bulan: jumlah Leads dan Quotations (bar sederhana).
- Tabel ringkas: Leads by Stage dan Quotations by Status (termasuk total rupiah).
- Sales Leaderboard: peringkat berdasarkan total pipeline.
- Top Customers: berdasarkan pipeline value dan sales (quotation Accepted).
- Recent Activities: 10 aktivitas terbaru (sumber: activity_logs).

### Kriteria Penerimaan
- Semua metrik tampil dalam <300ms pada data realistis.
- Format rupiah konsisten "Rp ".
- Tanpa dependensi library chart eksternal; visualisasi menggunakan CSS sederhana.

## 🧩 Problem Statement
Proses penjualan B2B manual menyebabkan hilangnya tracking, minim histori, dan sulit diskalakan. Dibutuhkan modul dasar yang rapi, terukur, dan siap diperluas.

## ✅ Goals
- Mengelola leads dan pipeline secara sistematis.
- Menghasilkan quotation formal dalam format PDF.
- Mendukung approval internal (opsional).
- Menyediakan struktur data kompatibel untuk modul ERP berikutnya.
- Menerapkan role-based access control.

## 🚫 Non-Goals
- Tidak membuat Sales Order.
- Tidak membuat Delivery Order.
- Tidak membuat Invoice dan Payment.
- Tidak mengelola inventory.
- Tidak mengelola purchase order.

## 👥 User Roles & Permissions

### Admin
- Full access: manage user, customer, pipeline, quotation.
- Override approval rules.
- View all data.

### Sales
- Kelola leads dan pipeline.
- Buat quotation.
- Tidak bisa menghapus data yang bukan miliknya (opsional).
- Tidak bisa override approval.

## 🚀 Fitur Utama

### Customer Management
- Add/Edit/Delete customer.
- Field minimum: company_name, pic_name, phone, email, address, notes.
- Constraint: Customer adalah entitas independen; lead tidak menggantikan customer.
- Fitur tambahan: Export CSV (daftar customer) & Import CSV (buat/update berdasarkan email).

### Lead & Sales Pipeline
- Pipeline berbasis stage Kanban:
  - Initial Contact → Needs Analysis → Budgetary Check → Quotation Sent → Negotiation → Closing (Won/Lost)
- Fitur:
  - CRUD Leads
  - Assign lead ke sales
  - Update pipeline stage
  - Notes & activity log
  - Reminder (manual)
  - Filtering berdasarkan sales, stage, date
- Fitur tambahan:
  - Export/Import CSV untuk Leads
  - Export/Import Pipeline CSV untuk update stage massal (lead_id, stage, closing_reason)
- Rules:
  - Lead hanya dapat berpindah stage secara berurutan.
  - Closing membutuhkan reason (Won/Lost). Sistem otomatis mengisi reason saat quotation Accepted.

### Quotation Generator
- Create quotation dari customer.
- Tambah item quotation: product_name, description, qty, unit_price, discount (opsional).
- Perhitungan: subtotal, discount (nominal rupiah), tax (opsional), grand total.
- Generate PDF dengan template resmi perusahaan.
- Kirim PDF via email customer.
- Email dikirim melalui queue untuk performa.
- Status quotation: Draft, Sent, Accepted, Rejected.
- Approval workflow (opsional):
  - Jika total discount atau margin tertentu dilanggar → status Pending Approval.
  - Admin dapat approve / reject.

### Integration Rules (Future ERP)
- Modul siap diperluas menjadi Sales Order tanpa refactor.
- quotation.id menjadi referensi utama untuk Sales Order.
- quotation_items kompatibel dengan sales_order_items.
- Field wajib pada quotation: valid_until, payment_term, delivery_estimate.

## 🏭 System Workflow

### Lead → Quotation
- Sales create lead.
- Sales move lead ke stage "Quotation Sent".
- Quotation dibuat dan dikirim.
- Status berubah: Draft → Sent.

### Quotation → Closing
- Jika customer setuju → quotation menjadi Accepted, pipeline update → Won.
- Jika customer menolak → pipeline update → Lost, wajib isi reason.

## 📊 Data Model (High-Level ERD)

### customers
- id
- company_name
- pic_name
- phone
- email
- address
- notes

### leads
- id
- customer_id
- assigned_to (user_id)
- stage
- potential_value
- notes

### lead_activities
- id
- lead_id
- user_id
- activity_type
- description

### quotations
- id
- quotation_number
- customer_id
- lead_id
- created_by (FK → users.id)
- status
- valid_until
- payment_term
- delivery_estimate
- remarks
- subtotal
- discount_total
- tax_total
- grand_total

### quotation_items
- id
- quotation_id
- product_name
- description
- qty
- unit_price
- discount
- total

### users
- id
- name
- role

## 🔧 APIs / Endpoints (High-Level)

### Customers
- GET /customers
- POST /customers
- PUT /customers/{id}
- DELETE /customers/{id}

### Leads
- GET /leads
- POST /leads
- PUT /leads/{id}
- POST /leads/{id}/move-stage

### Quotation
- GET /quotations
- POST /quotations
- PUT /quotations/{id}
- POST /quotations/{id}/send
- POST /quotations/{id}/accept
- POST /quotations/{id}/reject

## 🧱 Technical Requirements
- Laravel architecture: modular monolith.
  - /app/Modules/Customers
  - /app/Modules/Leads
  - /app/Modules/Quotations
- PDF Generator: Laravel DOMPDF / Snappy.
- Email Integration: Laravel Mail dengan SMTP company.
- Queue worker untuk pengiriman email.
- Security:
  - Policies per model
  - Role-based menu restriction
  - Activity log untuk actions sensitif
  - HTTP Security Headers (XFO=DENY, nosniff, no-referrer, Permissions-Policy minimal, HSTS pada HTTPS)
  - Force HTTPS di production (redirect 301)
  - Rate limiting autentikasi (login 10/min; forgot/reset 5/min)

## 📈 Non-Functional Requirements
- Performance: <300ms response untuk endpoint utama.
- Reliability: data konsisten antar module.
- Scalability: struktur siap untuk penambahan Sales Order dan Inventory.
- Auditability: semua perubahan sensitif di-log.
- Maintainability: batas modular yang jelas.

## 🔄 Future Expansion
PRD ini menjamin kompatibilitas dengan modul berikut:
- Sales Order
- Delivery Order
- Inventory Reservation
- Invoice & Payment
- Procurement (PO untuk barang out of stock)
- AR Dashboard
