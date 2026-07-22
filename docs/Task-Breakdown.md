<div style="text-align: center; margin-bottom: 30px;">
  <img src="../public/images/logo-lfc.png" alt="LFC Logo" width="100" style="border-radius: 50%;">
  <h1 style="margin-top: 15px; color: #111827;">PT LFC Teknologi Indonesia</h1>
  <p style="color: #6b7280; margin-top: 5px; font-size: 16px;">Making Solutions Work</p>
</div>

# Task Breakdown (8–12 Minggu)

Output akhir: Modul Sales Pipeline + Quotation Generator siap produksi, modular, scalable, sesuai README/PRD/ERD/Feature Specification.

## 📚 Daftar Isi
- [Phase 0 — Project Preparation](#phase-0--project-preparation-1-2-hari)
- [Phase 1 — User & Role Foundation](#phase-1--user--role-foundation-3-5-hari)
- [Phase 2 — Customer Management](#phase-2--customer-management-3-4-hari)
- [Phase 3 — Lead & Sales Pipeline](#phase-3--lead--sales-pipeline-7-10-hari)
- [Phase 4 — Quotation Generator](#phase-4--quotation-generator-10-14-hari)
- [Phase 5 — Dashboard & Reporting](#phase-5--dashboard--reporting-3-5-hari)
- [Phase 6 — Security, QA, Finishing](#phase-6--security-qa-finishing-3-7-hari)

## Phase 0 — Project Preparation (1–2 hari)
**T0.0 Setup Environment**
- Install Laravel (selesai).
- Setup database MySQL dan migrate awal (selesai).
- Setup Git repository (selesai).
- Setup basic .env (selesai).

**T0.1 Project Structure**
- Buat folder modular (selesai):
  - /app/Modules/Customers
  - /app/Modules/Leads
  - /app/Modules/Quotations
- Setup route grouping per module (selesai).

**Deliverables**
- Project Laravel berjalan (selesai).
- Struktur folder siap (selesai).

## Phase 1 — User & Role Foundation (3–5 hari)
**T1.1 Authentication**
- Implement Laravel Breeze/Fortify (selesai).
- Login/Logout (selesai).

**T1.2 Role-based Access Control**
- Tambahkan field role di tabel users (Admin, Sales) (selesai).
- Implement policy dan middleware role check (selesai).

**T1.3 User Management (Admin Only)**
- CRUD users (selesai).
- Reset password (selesai).

**Deliverables**
- Sistem login aktif (selesai).
- Role-based access berjalan (selesai).
- CRUD user tersedia (selesai).

## Phase 2 — Customer Management (3–4 hari)
**T2.1 Database & Model**
- Tabel customers (selesai).
- Model + migration (selesai).

**T2.2 CRUD Customer**
- List, detail, create, update, delete (selesai).
- Validasi input sesuai Feature Specification (selesai).
- Search & filter dasar (selesai).

**T2.3 Integrasi Role**
- Sales: bisa buat & edit customer (selesai).
- Admin: full access (selesai).

**Deliverables**
- Customer module siap produksi (selesai).

## Phase 3 — Lead & Sales Pipeline (7–10 hari)
**T3.1 Database Design**
- Tabel leads (selesai).
- Tabel lead_activities (selesai).

**T3.2 CRUD Leads**
- Create lead (customer + info) (selesai).
- Edit lead (selesai).
- Delete lead (admin only) (selesai).

**T3.3 Pipeline View (Kanban)**
- Stage list:
  - Initial Contact
  - Needs Analysis
  - Budgetary Check
  - Quotation Sent
  - Negotiation
  - Closing (Won/Lost)
- Drag & drop (opsional).
- Versi dasar: change stage via dropdown (selesai).

**T3.4 Lead Activities**
- Add note (selesai).
- Add meeting/call log (selesai).
- Timeline view (selesai).

**T3.5 Stage Logic**
- Validasi perpindahan stage berurutan (selesai).
- Reason wajib untuk Won/Lost (selesai).

**Deliverables**
- Pipeline sales berfungsi penuh (selesai).
- Lead activity log tersedia (selesai).

## Phase 4 — Quotation Generator (10–14 hari)
Bagian paling penting dan kompleks.

**T4.1 Database**
- Tabel quotations (selesai).
- Tabel quotation_items (selesai).
- (Opsional) quotation_approvals, email_logs (selesai).

**T4.2 Create Quotation**
- Select customer (selesai).
- Select lead (opsional) (selesai).
- Input terms: valid_until, payment_term, delivery_estimate, remarks (selesai).

**T4.3 Manage Quotation Items**
- Add, edit, delete item (selesai).
- Kalkulasi otomatis: subtotal, discount (nominal rupiah), tax, grand total (selesai).

**T4.4 Quotation Status**
- Draft → Sent → Accepted/Rejected (selesai).
- Pending Approval (opsional) (selesai).

**T4.5 Generate PDF**
- Template perusahaan (selesai).
- Tabel item, header, footer (selesai).
- Format rapi dan profesional (selesai).

**T4.6 Send Email**
- Attach PDF (selesai).
- Auto update status menjadi Sent, pengiriman via queue (selesai).

**T4.7 Approval Rules (Opsional)**
- Jika discount > threshold → Pending Approval (selesai).
- Admin approve → Accepted (selesai).

**Deliverables**
- Quotation generator lengkap (selesai).
- PDF formal (selesai).
- Email sender berjalan (selesai).

## Phase 5 — Dashboard & Reporting (3–5 hari)
**T5.1 Dashboard Sales**
- Jumlah leads tiap stage (selesai).
- Jumlah quotation (Draft, Sent, Accepted) (selesai).
- Pipeline summary (selesai).
- Export/Import CSV:
  - Customers (selesai)
  - Leads (selesai)
  - Pipeline (export & import stage, selesai)

**T5.2 Quotation List Filters**
- By date (selesai).
- By customer (selesai).
- By status (selesai).

**Deliverables**
- Dashboard analitik (kartu, tabel, grafik) (selesai).

## Phase 6 — Security, QA, Finishing (3–7 hari)
**T6.1 Activity Log**
- Log create/update/delete konsisten (payload + subject_name) untuk customer, lead, quotation (selesai).

**T6.5 Data Consistency**
- Penomoran quotation concurrency‑safe via sequence table (selesai).

**T6.2 Permission Review**
- Sales tidak bisa delete quotation (selesai).
- Sales tidak bisa delete lead milik sales lain (selesai).
- Admin full access (selesai).

**T6.3 UI Polish**
- Basic styling (selesai).
- Improve UX input forms (selesai).

**T6.4 Testing**
- Unit tests (selesai).
- Integration tests (selesai).
- Manual test untuk seluruh fitur utama (selesai).

**T6.6 Authentication Adjustments**
- Nonaktifkan register, alur login langsung dari index (selesai).

**T6.7 Security Hardening**
- Force HTTPS di production (selesai).
- HTTP Security Headers global (XFO, nosniff, no-referrer, Permissions-Policy, HSTS pada HTTPS) (selesai).
- Rate limit login/forgot/reset (selesai).

**Deliverables**
- Sistem siap deploy (selesai).
