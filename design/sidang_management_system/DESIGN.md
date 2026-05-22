---
name: Sidang Management System
colors:
  surface: '#FFFFFF'
  surface-dim: '#d9d9e5'
  surface-bright: '#faf8ff'
  surface-container-lowest: '#ffffff'
  surface-container-low: '#f3f3fe'
  surface-container: '#ededf9'
  surface-container-high: '#e7e7f3'
  surface-container-highest: '#e1e2ed'
  on-surface: '#191b23'
  on-surface-variant: '#434655'
  inverse-surface: '#2e3039'
  inverse-on-surface: '#f0f0fb'
  outline: '#737686'
  outline-variant: '#c3c6d7'
  surface-tint: '#0053db'
  primary: '#004ac6'
  on-primary: '#ffffff'
  primary-container: '#2563eb'
  on-primary-container: '#eeefff'
  inverse-primary: '#b4c5ff'
  secondary: '#565e74'
  on-secondary: '#ffffff'
  secondary-container: '#dae2fd'
  on-secondary-container: '#5c647a'
  tertiary: '#943700'
  on-tertiary: '#ffffff'
  tertiary-container: '#bc4800'
  on-tertiary-container: '#ffede6'
  error: '#DC2626'
  on-error: '#ffffff'
  error-container: '#ffdad6'
  on-error-container: '#93000a'
  primary-fixed: '#dbe1ff'
  primary-fixed-dim: '#b4c5ff'
  on-primary-fixed: '#00174b'
  on-primary-fixed-variant: '#003ea8'
  secondary-fixed: '#dae2fd'
  secondary-fixed-dim: '#bec6e0'
  on-secondary-fixed: '#131b2e'
  on-secondary-fixed-variant: '#3f465c'
  tertiary-fixed: '#ffdbcd'
  tertiary-fixed-dim: '#ffb596'
  on-tertiary-fixed: '#360f00'
  on-tertiary-fixed-variant: '#7d2d00'
  background: '#faf8ff'
  on-background: '#191b23'
  surface-variant: '#e1e2ed'
  navy: '#0F172A'
  blue-light: '#DBEAFE'
  bg-main: '#F8FAFC'
  border: '#E2E8F0'
  text-primary: '#0F172A'
  text-secondary: '#64748B'
  success: '#16A34A'
  success-bg: '#DCFCE7'
  warning: '#F59E0B'
  warning-bg: '#FEF3C7'
  error-bg: '#FEE2E2'
  info: '#0284C7'
  info-bg: '#E0F2FE'
  purple: '#7C3AED'
  purple-bg: '#EDE9FE'
  neutral-status: '#94A3B8'
  neutral-status-bg: '#F1F5F9'
typography:
  page-title:
    fontFamily: Plus Jakarta Sans
    fontSize: 30px
    fontWeight: '700'
    lineHeight: '1.2'
  section-title:
    fontFamily: Plus Jakarta Sans
    fontSize: 19px
    fontWeight: '600'
    lineHeight: '1.4'
  body:
    fontFamily: Plus Jakarta Sans
    fontSize: 15px
    fontWeight: '400'
    lineHeight: '1.6'
  body-medium:
    fontFamily: Plus Jakarta Sans
    fontSize: 15px
    fontWeight: '500'
    lineHeight: '1.6'
  caption:
    fontFamily: Plus Jakarta Sans
    fontSize: 13px
    fontWeight: '400'
    lineHeight: '1.5'
  table-header:
    fontFamily: Plus Jakarta Sans
    fontSize: 13px
    fontWeight: '600'
    lineHeight: '1.4'
  button:
    fontFamily: Plus Jakarta Sans
    fontSize: 14px
    fontWeight: '600'
    lineHeight: '1'
  badge:
    fontFamily: Plus Jakarta Sans
    fontSize: 12px
    fontWeight: '600'
    lineHeight: '1'
rounded:
  sm: 0.25rem
  DEFAULT: 0.5rem
  md: 0.75rem
  lg: 1rem
  xl: 1.5rem
  full: 9999px
spacing:
  sidebar-width: 260px
  sidebar-collapsed: 80px
  topbar-height: 64px
  content-padding: 24px
  content-max-width: 1280px
  xs: 4px
  sm: 8px
  md: 16px
  lg: 24px
  xl: 32px
  2xl: 48px
---

# Sidang Management System — Design Guideline

> **Version:** 1.0.0  
> **Aplikasi:** Sidang Management System (SMS)  
> **Stack:** Laravel 11 · Livewire 3 · Alpine.js · Tailwind CSS  
> **Scope:** Panduan desain utama untuk seluruh role dan seluruh halaman frontend

---

## 1. Design Principle

SMS dirancang sebagai **clean academic dashboard** — profesional, rapi, modern, dan mudah dipahami oleh semua pengguna, mulai dari mahasiswa hingga operator dan pimpinan program studi.

| Prinsip | Penerapan |
|---|---|
| **Clean & Focused** | Minimalkan distraksi. Setiap halaman hanya punya satu aksi utama yang jelas. |
| **Status-First** | Setiap entri data wajib menampilkan status, deadline, dan aksi yang tersedia. |
| **Role Consistency** | Layout, komponen, dan pola interaksi seragam di seluruh role. |
| **Desktop-First Responsive** | Dioptimalkan untuk desktop, tetap nyaman di tablet dan mobile. |
| **Presentable** | Siap ditunjukkan ke dosen/klien tanpa perlu perubahan besar. |
| **Laravel-Ready** | Struktur komponen diterjemahkan langsung ke Blade component / Livewire component. |

---

## 2. Visual Identity

| Atribut | Nilai |
|---|---|
| **Nama Aplikasi** | Sidang Management System |
| **Singkatan** | SMS |
| **Karakter Visual** | Akademik · Formal · Terpercaya · Modern |
| **Tone Desain** | Professional, Clean, Structured, Friendly (mahasiswa), Data-oriented (admin) |

### Logo Mark
```
[ SMS ]   →  Logotype dengan ikon mortar board atau dokumen stilasi
```
- Gunakan versi **full** (ikon + teks) di sidebar expanded
- Gunakan versi **icon only** di sidebar collapsed
- Warna logo: Primary Blue `#2563EB` di atas background putih/navy

---

## 3. Color Palette

### 3.1 Brand Colors

```css
/* === PRIMARY === */
--color-navy:        #0F172A;   /* Primary Navy — header, sidebar dark mode */
--color-blue:        #2563EB;   /* Primary Blue — CTA, active state, link */
--color-blue-light:  #DBEAFE;   /* Light Blue — active menu bg, highlight */

/* === NEUTRAL === */
--color-bg:          #F8FAFC;   /* Background halaman */
--color-surface:     #FFFFFF;   /* Surface / Card */
--color-border:      #E2E8F0;   /* Border global */
--color-text-primary:#0F172A;   /* Teks utama */
--color-text-secondary:#64748B; /* Teks sekunder, caption */
```

### 3.2 Status Colors

```css
/* === STATUS === */
--color-success:     #16A34A;   /* Approved / Published / Clear */
--color-success-bg:  #DCFCE7;   /* Background badge success */

--color-warning:     #F59E0B;   /* Pending / Draft / Late reminder */
--color-warning-bg:  #FEF3C7;   /* Background badge warning */

--color-error:       #DC2626;   /* Rejected / Error / Late */
--color-error-bg:    #FEE2E2;   /* Background badge error */

--color-info:        #0284C7;   /* Info / Notification / Scheduled */
--color-info-bg:     #E0F2FE;   /* Background badge info */

--color-purple:      #7C3AED;   /* Report / Analytics / Finalized */
--color-purple-bg:   #EDE9FE;   /* Background badge purple */

--color-neutral:     #94A3B8;   /* Disabled / Locked / Not Started */
--color-neutral-bg:  #F1F5F9;   /* Background badge neutral */
```

### 3.3 Usage Rules

- **Jangan gunakan warna status untuk elemen non-status** (misal: tombol delete tidak boleh merah kecuali aksi destruktif)
- **Background card selalu** `#FFFFFF` di atas halaman `#F8FAFC`
- **Hover state table row:** `#F8FAFC`
- **Focus ring:** `2px solid #2563EB` dengan offset 2px

---

## 4. Typography

### 4.1 Font Stack

```css
/* Rekomendasi stack (pilih salah satu, konsisten satu proyek) */
font-family: 'Plus Jakarta Sans', sans-serif;
/* atau */
font-family: 'DM Sans', sans-serif;

/* Fallback */
font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
```

> **Catatan Tailwind:** Daftarkan di `tailwind.config.js` → `theme.extend.fontFamily`.

### 4.2 Type Scale

| Nama | Size | Weight | Line Height | Penggunaan |
|---|---|---|---|---|
| `page-title` | 28–32px | 700 Bold | 1.2 | Judul utama halaman |
| `section-title` | 18–20px | 600 SemiBold | 1.4 | Judul section/card |
| `body` | 14–16px | 400 Regular | 1.6 | Konten utama |
| `body-medium` | 14–16px | 500 Medium | 1.6 | Label, nama field |
| `caption` | 12–13px | 400 Regular | 1.5 | Helper text, timestamp |
| `table` | 13–14px | 400 Regular | 1.5 | Isi tabel |
| `table-header` | 12–13px | 600 SemiBold | 1.4 | Header kolom tabel |
| `button` | 14px | 600 SemiBold | 1 | Label tombol |
| `badge` | 11–12px | 600 SemiBold | 1 | Label status badge |

### 4.3 Tailwind Classes Reference

```html

Judul Halaman


Judul Section


Deskripsi konten.


Diperbarui 2 jam lalu
```

---

## 5. Layout System

### 5.1 Struktur Global

```
┌─────────────────────────────────────────────────────┐
│                   TOPBAR (64px)                     │
├──────────────┬──────────────────────────────────────┤
│              │  Breadcrumb                          │
│   SIDEBAR    │  Page Header (Title + Action)        │
│  (260px /    │  ─────────────────────────────────── │
│   80px       │  Summary Cards (optional)            │
│  collapsed)  │  ─────────────────────────────────── │
│              │  MAIN CONTENT                        │
│              │  (Tables / Forms / Detail Cards)     │
│              │                                      │
└──────────────┴──────────────────────────────────────┘
```

### 5.2 Dimensi & Spacing

```css
/* Layout */
--sidebar-width:        260px;
--sidebar-collapsed:    80px;
--topbar-height:        64px;
--content-padding:      24px;
--content-max-width:    1280px;

/* Border Radius */
--radius-card:          16px;   /* .rounded-2xl */
--radius-button:        10px;   /* .rounded-[10px] */
--radius-input:         10px;   /* .rounded-[10px] */
--radius-badge:         999px;  /* .rounded-full */
--radius-modal:         20px;   /* .rounded-[20px] */

/* Spacing Scale */
--space-xs:   4px;
--space-sm:   8px;
--space-md:   16px;
--space-lg:   24px;
--space-xl:   32px;
--space-2xl:  48px;
```

---

## 6. Global Components

### 6.1 AppShell

```blade
{{-- resources/views/layouts/app.blade.php --}}
<div class="flex h-screen bg-slate-50 overflow-hidden">
    <x-sidebar />
    <div class="flex flex-col flex-1 overflow-hidden">
        <x-topbar />
        <main class="flex-1 overflow-y-auto p-6">
            {{ $slot }}
        </main>
    </div>
</div>
```

---

## 7. Status Badge Standard

| Status Key | Warna | Label |
|---|---|---|
| `draft` | Yellow | Draft |
| `diajukan` | Blue | Diajukan |
| `revisi_berkas` | Orange | Revisi Berkas |
| `tervalidasi` | Green | Tervalidasi |
| `pending` | Yellow | Pending |
| `approved` | Green | Approved |
| `rejected` | Red | Rejected |
| `scheduled` | Blue | Scheduled |
| `published` | Green | Published |
| `rescheduled` | Orange | Rescheduled |
| `ongoing` | Blue | Ongoing |
| `clear` | Green | Clear |
| `finalized` | Purple | Finalized |
| `not_started` | Gray | Not Started |
| `draft_form` | Yellow | Draft Form |
| `submitted` | Green | Submitted |
| `locked` | Gray | Locked |
| `on_time` | Green | On Time |
| `late` | Red | Late |
| `pending_review` | Yellow | Pending Review |

---

## 14. Role Menu Consistency

### Mahasiswa
```
1. Dashboard          → home
2. Pendaftaran Sidang → clipboard-document-list
3. Berkas Persyaratan → folder-open
4. Jadwal Sidang      → calendar-days
5. Nilai Sidang       → academic-cap
6. Revisi Sidang      → pencil-square
7. Notifikasi         → bell
8. Profil             → user-circle
```

### Admin / Operator
```
1.  Dashboard             → squares-2x2
2.  Master Data           → circle-stack
3.  Pendaftaran & Berkas  → clipboard-document-check
4.  Chat Berkas           → chat-bubble-left-right
5.  Penjadwalan Sidang    → calendar-plus
6.  Import Excel Jadwal   → arrow-up-tray
7.  Perubahan Jadwal      → calendar-days
8.  Perubahan Penguji     → user-group
9.  Sidang Berlangsung    → play-circle
10. Penilaian & Nilai     → star
11. Revisi Sidang         → pencil-square
12. Dokumen & Template    → document-duplicate
13. Rekap Honor           → banknotes
14. Laporan               → chart-bar
15. Notifikasi            → bell
16. Audit Log             → clock-history (atau list-bullet)
17. Pengaturan            → cog-6-tooth
```
