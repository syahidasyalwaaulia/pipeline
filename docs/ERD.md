<div style="text-align: center; margin-bottom: 30px;">
  <img src="../public/images/logo-lfc.png" alt="LFC Logo" width="100" style="border-radius: 50%;">
  <h1 style="margin-top: 15px; color: #111827;">PT LFC Teknologi Indonesia</h1>
  <p style="color: #6b7280; margin-top: 5px; font-size: 16px;">Making Solutions Work</p>
</div>

# ERD – Sales Pipeline + Quotation Generator

Entities, Fields, Data Types, Keys, dan Relasi untuk modul Sales Pipeline + Quotation Generator. Struktur mengikuti PRD dan README agar konsisten dan siap ekspansi ERP.
Database: MySQL.

## 📚 Daftar Isi
- [Ringkasan](#-ringkasan)
- [Entitas Utama](#-entitas-utama)
  - [Users](#users)
  - [Customers](#customers)
  - [Leads](#leads)
  - [Lead Activities](#lead-activities)
  - [Quotations](#quotations)
  - [Quotation Items](#quotation-items)
  - [Quotation Approvals](#quotation-approvals-opsional)
  - [Email Logs](#email-logs-opsional)
- [Relasi](#-relasi)
- [Ekspansi ERP](#-ekspansi-erp)
 - [Tabel Sistem](#-tabel-sistem)

## 🎯 Ringkasan
- Modul ini mengelola customer, lead, quotation, dan aktivitas sales.
- Relasi dirancang agar kompatibel dengan modul Sales Order, Delivery, Invoice, dan Payment.
- Tabel opsional disediakan untuk approval dan email log.

## 🧩 Entitas Utama

### Users
Digunakan untuk autentikasi dan role.

**users**
- id (PK, bigint, auto)
- name (varchar 150)
- email (varchar 150, unique)
- password (varchar 255)
- role (enum: admin, sales)
- created_at
- updated_at

**Relasi**
- 1 user → banyak leads (assigned_to)
- 1 user → banyak lead_activities
- 1 user → banyak quotations (created_by)

### Customers
Master data customer.

**customers**
- id (PK)
- company_name (varchar 200)
- pic_name (varchar 150)
- phone (varchar 50)
- email (varchar 150)
- address (text)
- notes (text, nullable)
- created_at
- updated_at

**Relasi**
- 1 customer → banyak leads
- 1 customer → banyak quotations
- (future) sales_orders, invoices, delivery_orders berelasi langsung ke customer

### Leads
Lead atau calon penjualan dalam pipeline.

**leads**
- id (PK)
- customer_id (FK → customers.id)
- assigned_to (FK → users.id)
- stage (enum: initial_contact, needs_analysis, budgetary_check, quotation_sent, negotiation, won, lost)
- potential_value (decimal 15,2)
- closing_reason (text, nullable)
- notes (text)
- created_at
- updated_at

**Relasi**
- 1 lead → banyak activities
- 1 lead → banyak quotations
- 1 lead → 1 customer

### Lead Activities
Log aktivitas untuk lead.

**lead_activities**
- id (PK)
- lead_id (FK → leads.id)
- user_id (FK → users.id)
- activity_type (varchar 100)
- description (text)
- created_at

**Relasi**
- 1 lead → banyak activities
- 1 user → banyak activities

### Quotations
Quotation inti, dapat berkembang menjadi Sales Order.

**quotations**
- id (PK)
- quotation_number (varchar 50, unique)
- lead_id (FK → leads.id, nullable)
- customer_id (FK → customers.id)
- created_by (FK → users.id)
- status (enum: draft, sent, pending_approval, accepted, rejected)
- valid_until (date)
- payment_term (varchar 50)
- delivery_estimate (varchar 100)
- remarks (text)
- subtotal (decimal 15,2)
- discount_total (decimal 15,2)
- tax_total (decimal 15,2)
- grand_total (decimal 15,2)
- created_at
- updated_at

**Relasi**
- 1 quotation → banyak quotation_items
- 1 customer → banyak quotations
- 1 lead → banyak quotations

### Quotation Items
Item per quotation.

**quotation_items**
- id (PK)
- quotation_id (FK → quotations.id)
- product_name (varchar 150)
- description (text, nullable)
- qty (int)
- unit_price (decimal 15,2)
- discount (decimal 15,2)
- total (decimal 15,2)
- created_at
- updated_at

**Relasi**
- 1 quotation → banyak items

### Quotation Approvals (Opsional)
Untuk approval internal, misalnya jika discount terlalu besar.

**quotation_approvals**
- id (PK)
- quotation_id (FK → quotations.id)
- approved_by (FK → users.id)
- status (enum: pending, approved, rejected)
- reason (text)
- created_at
- updated_at

### Email Logs (Opsional)
Pelacakan pengiriman quotation ke customer.

**email_logs**
- id (PK)
- quotation_id (FK → quotations.id)
- recipient_email (varchar 150)
- status (enum: success, failed)
- sent_at (datetime)
- error_message (text, nullable)

### Tabel Sistem
Digunakan untuk menjaga konsistensi nomor dokumen dan audit.

**quotation_sequences**
- id (PK)
- prefix (varchar, unique) — format: QTN-YYYYMM-
- last_number (int)
- created_at
- updated_at
Catatan: prefix bersifat unik per bulan; last_number bertambah secara atomik untuk mencegah race condition penomoran.

**activity_logs**
- id (PK)
- user_id (FK → users.id)
- action (varchar 50)
- subject_type (varchar 50)
- subject_id (bigint)
- subject_name (varchar, nullable)
- payload (json, nullable)
- created_at
- updated_at

## 🔗 Relasi
- users (1) → (N) leads.assigned_to
- users (1) → (N) lead_activities.user_id
- users (1) → (N) quotations.created_by
- users (1) → (N) quotation_approvals.approved_by
- users (1) → (N) activity_logs.user_id
- customers (1) → (N) leads.customer_id
- customers (1) → (N) quotations.customer_id
- leads (1) → (N) lead_activities.lead_id
- leads (1) → (N) quotations.lead_id
- quotations (1) → (N) quotation_items.quotation_id
- quotations (1) → (N) quotation_approvals.quotation_id
- quotations (1) → (N) email_logs.quotation_id

## 🔄 Ekspansi ERP
Struktur ini siap untuk penambahan tanpa refactor besar:
- Sales Order
- Delivery Order
- Invoice
- Payment
- Inventory
- Catatan keamanan operasional:
  - Keamanan transport dan header tidak mempengaruhi skema ERD. Sistem menerapkan HTTP Security Headers (XFO, nosniff, no-referrer, Permissions-Policy) dan HSTS pada HTTPS, serta pemaksaan HTTPS di production. Rate limit diterapkan untuk endpoint autentikasi.

Contoh future table:
- sales_orders: quotation_id (FK), customer_id
- delivery_orders: sales_order_id
- invoices: sales_order_id
- payments: invoice_id
