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

### 5.3 Card Grid Dashboard

| Breakpoint | Kolom Stats Card | Kolom Table/List |
|---|---|---|
| Desktop (≥1280px) | 4 kolom | Full width |
| Laptop (≥1024px) | 3–4 kolom | Full width |
| Tablet (≥768px) | 2 kolom | Full width + scroll |
| Mobile (<768px) | 1 kolom | List card |

### 5.4 Tailwind Grid Classes

```html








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

### 6.2 Sidebar

**Struktur:**
```
┌─────────────────┐
│  [Logo SMS]     │  ← Logo area (64px height)
├─────────────────┤
│  Nav Menu       │  ← Scrollable menu list
│  (role-based)   │
├─────────────────┤
│  User Profile   │  ← Sticky di bottom
│  Logout         │
└─────────────────┘
```

**Aturan:**
- Background sidebar: `#0F172A` (Navy) — **dark sidebar style**
- Text menu default: `#94A3B8`
- Menu aktif: background `rgba(37,99,235,0.15)`, text `#60A5FA`, icon `#60A5FA`
- Hover menu: background `rgba(255,255,255,0.05)`
- Icon: line icon (Heroicons atau Phosphor), ukuran 20px
- Expanded: icon + label; Collapsed: icon only + tooltip
- Toggle collapse via chevron/hamburger di topbar

```html


    
    Dashboard




    
    Pendaftaran Sidang

```

### 6.3 Topbar

```html

    
    
        
        
    

    
    
        
        
        
    

```

### 6.4 Breadcrumb

```html

    Dashboard
    
    Penjadwalan
    
    Detail Jadwal

```

### 6.5 PageHeader

```html

    
        Penjadwalan Sidang
        
            Kelola dan atur jadwal sidang mahasiswa semester ini.
        
    
    
        
        Import Excel
        
        + Tambah Jadwal
    

```

### 6.6 DashboardCard (Stats Card)

```html

    
        Total Pendaftar
        
            
        
    
    128
    
        
        +12 dari minggu lalu
    

```

### 6.7 DataTable

```html

    
    
        
        
        
    

    
    
        
            
                
                    
                        Nama Mahasiswa
                    
                    
                    
                        Aksi
                    
                
            
            
                @foreach($items as $item)
                
                    {{ $item->nama }}
                    
                    
                        
                    
                
                @endforeach
            
        
    

    
    
        {{ $items->links() }}
    

```

### 6.8 StatusBadge

```html
{{-- resources/views/components/status-badge.blade.php --}}
@props(['status'])

@php
$config = [
    'draft'          => ['bg-yellow-100 text-yellow-700',   'Draft'],
    'diajukan'       => ['bg-blue-100 text-blue-700',       'Diajukan'],
    'revisi_berkas'  => ['bg-orange-100 text-orange-700',   'Revisi Berkas'],
    'tervalidasi'    => ['bg-green-100 text-green-700',     'Tervalidasi'],
    'pending'        => ['bg-yellow-100 text-yellow-700',   'Pending'],
    'approved'       => ['bg-green-100 text-green-700',     'Approved'],
    'rejected'       => ['bg-red-100 text-red-700',         'Rejected'],
    'scheduled'      => ['bg-blue-100 text-blue-700',       'Scheduled'],
    'published'      => ['bg-green-100 text-green-700',     'Published'],
    'rescheduled'    => ['bg-orange-100 text-orange-700',   'Rescheduled'],
    'ongoing'        => ['bg-blue-100 text-blue-700',       'Ongoing'],
    'clear'          => ['bg-green-100 text-green-700',     'Clear'],
    'finalized'      => ['bg-purple-100 text-purple-700',   'Finalized'],
    'not_started'    => ['bg-slate-100 text-slate-500',     'Not Started'],
    'submitted'      => ['bg-green-100 text-green-700',     'Submitted'],
    'locked'         => ['bg-slate-100 text-slate-500',     'Locked'],
    'on_time'        => ['bg-green-100 text-green-700',     'On Time'],
    'late'           => ['bg-red-100 text-red-700',         'Late'],
    'pending_review' => ['bg-yellow-100 text-yellow-700',   'Pending Review'],
];
[$classes, $label] = $config[$status] ?? ['bg-slate-100 text-slate-500', ucfirst($status)];
@endphp


    {{ $label }}

```

### 6.9 Button Variants

```html


    
    Tambah Data




    
    Export




    
    Hapus




    

```

### 6.10 Form Components

```html


    
        Judul Skripsi
        *
    
    
    Maksimal 200 karakter
    
    Judul skripsi wajib diisi.




    
        Program Studi
        *
    
    
        Pilih program studi...
        Teknik Informatika
    




    Catatan
    

```

### 6.11 FileUploader

```html


    
    
        Drag & drop file di sini
    
    
        atau klik untuk memilih file
    
    
        Format: PDF · Maks. 10MB
    

    

    
    
        
            
        
        
    

    
    
        
        
            
            
        
        
            
        
    

```

### 6.12 StepperForm

```html


    @foreach($steps as $i => $step)
        
            
                @if($currentStep > $i)
                    
                @else
                    {{ $i + 1 }}
                @endif
            
            
                {{ $step['label'] }}
            
        
        @if(!$loop->last)
            
        @endif
    @endforeach

```

### 6.13 TimelineProgress

```html

    @foreach($timeline as $item)
    
        
        
            
            
            @if(!$loop->last)
                
            @endif
        
        
        
            {{ $item['label'] }}
            {{ $item['date'] }}
            @if(isset($item['note']))
                {{ $item['note'] }}
            @endif
        
    
    @endforeach

```

### 6.14 Modal

```html



    
    

    
    

        
        
            Konfirmasi Aksi
            
                
            
        

        
        
            Konten modal di sini.
        

        
        
            Batal
            Konfirmasi
        
    

```

### 6.15 Toast Notification

```html



    
    
        
    

    
        
        
    

    
        
    

```

### 6.16 EmptyState

```html

    
        
    
    
        Belum Ada Data
    
    
        Belum ada pendaftaran sidang yang masuk. Data akan muncul di sini setelah mahasiswa mendaftar.
    
    + Tambah Manual

```

### 6.17 LoadingSkeleton

```html


    
        
        
    
    
    




    
    
    
    

```

### 6.18 NotificationBell & NotificationList

```html


    
        
        
        
    

    
    
        
            Notifikasi
            
                Tandai semua dibaca
            
        
        
            
            
                
                    
                
                
                    Berkas Disetujui
                    
                        Berkas persyaratan kamu telah divalidasi oleh admin.
                    
                    2 jam lalu
                
                
                
            
        
        
            
                Lihat semua notifikasi →
            
        
    

```

### 6.19 CalendarView

```html


    
        
            
        
        Juni 2025
        
            
        
    
    
    
        @foreach(['Min','Sen','Sel','Rab','Kam','Jum','Sab'] as $day)
            {{ $day }}
        @endforeach
        
        
            12
            
            
        
    

```

### 6.20 AuditLogTable

```html

    
        
            Waktu
            User
            Aksi
            Target
            IP
        
    
    
        
            2025-06-10 09:23
            
                Admin Operator
                admin@itpln.ac.id
            
            
                
                    APPROVE
                
            
            Berkas #1042 — Ahmad Rizki
            192.168.1.5
        
    

```

### 6.21 DocumentCard

```html

    
    
        
    

    
        
            Transkrip_Nilai_Ahmad.pdf
        
        
            PDF · 2.4 MB · Diunggah 10 Jun 2025
        
    

    

    
        
            
        
        
            
        
    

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

> **Aturan:** Status **tidak boleh** hanya menggunakan warna — selalu sertakan teks label. Badge `Locked` dan `Not Started` tidak menggunakan warna merah/hijau untuk menghindari kebingungan dengan status aktif.

---

## 8. Sidebar Rules

- **Background:** `#0F172A` (dark navy) — konsisten seluruh role
- **Logo SMS** di bagian atas, tinggi area logo = 64px (sejajar topbar)
- **Menu list** di tengah — scrollable jika menu banyak
- **Profile + Logout** sticky di bagian bawah
- **Active menu state:** `background: rgba(37,99,235,0.12)`, text & icon: `#60A5FA`
- **Hover state:** `background: rgba(255,255,255,0.06)`, text: `#CBD5E1`
- **Icon library:** Heroicons (line) — konsisten seluruh halaman
- **Icon size:** 20px (w-5 h-5)
- **Menu item padding:** `px-3 py-2.5`
- **Border radius item:** `rounded-xl` (12px)
- **Label menu:** singkat, max 3 kata, tidak disingkat dengan cara membingungkan
- **Section separator:** divider tipis `border-slate-700/50` dengan label section optional
- **Urutan menu:** mengikuti workflow kerja user (lihat Section 14)
- **Collapsed mode:** icon only + Tooltip saat hover
- **Role label:** tampil di bawah nama user di bagian bottom

---

## 9. Topbar Rules

| Elemen | Posisi | Keterangan |
|---|---|---|
| Hamburger toggle | Kiri | Expand/collapse sidebar |
| Breadcrumb | Kiri (setelah hamburger) | Navigasi halaman aktif |
| Global search | Tengah/Kiri | `Ctrl+K` shortcut |
| Notification bell | Kanan | Badge count unread |
| User avatar | Kanan | Dropdown profile + logout |
| Role label | Di dalam dropdown | Label role aktif |

- **Background:** `#FFFFFF`, `border-bottom: 1px solid #E2E8F0`
- **Height:** 64px
- **Search:** placeholder "Cari mahasiswa, jadwal, dokumen…"
- **Avatar:** foto profil atau inisial nama, lingkaran, ukuran 36px

---

## 10. Table Rules

Setiap DataTable wajib memiliki:

| Elemen | Wajib | Keterangan |
|---|---|---|
| Search input | ✅ | Filter real-time |
| Filter dropdown | ✅ | Min. 1 filter (status) |
| Header kolom | ✅ | Uppercase, 12px, semibold |
| Status badge | ✅ | Di kolom status |
| Action button | ✅ | Kolom paling kanan |
| Pagination | ✅ | 10/25/50 per halaman |
| Empty state | ✅ | Saat data kosong |
| Loading skeleton | ✅ | Saat fetch data |
| Hover row | ✅ | `hover:bg-slate-50` |
| Checkbox bulk | ⚙️ | Jika ada bulk action |
| Sort kolom | ⚙️ | Opsional per kolom |
| Export button | ⚙️ | Jika diperlukan |

- **Kolom action** selalu di kanan, menggunakan ghost icon button
- **Row click** bisa navigasi ke detail atau buka drawer
- **Responsive:** horizontal scroll di tablet/mobile

---

## 11. Form Rules

| Elemen | Aturan |
|---|---|
| Label | Selalu ada, font-medium, di atas input |
| Required indicator | Asterisk merah `*` setelah label |
| Placeholder | Singkat dan deskriptif |
| Helper text | Tampil di bawah input, `text-xs text-slate-500` |
| Error message | Di bawah input, `text-xs text-red-600`, tampil setelah submit/blur |
| Tombol submit | Di kanan bawah, primary button |
| Tombol batal | Di kiri tombol submit, secondary button |
| Form panjang | Gunakan StepperForm atau section card dengan divider |
| Input disabled | `bg-slate-50 text-slate-400 cursor-not-allowed` |
| Focus state | `ring-2 ring-blue-500 border-blue-500` |
| Error state | `border-red-400 ring-2 ring-red-200` |

---

## 12. File Upload Rules

| Elemen | Keterangan |
|---|---|
| Drag & drop area | Border dashed, hover state berubah warna |
| Browse button | Link/button di dalam area drag & drop |
| Format info | Tampil di bawah area (misal: "PDF · Maks. 10MB") |
| Progress bar | Muncul saat upload berlangsung |
| Preview file | Nama file + ukuran + icon type |
| Status upload | Loading → Success/Error |
| Upload ulang | Button ganti/hapus file setelah upload |
| Multiple files | Grid card preview jika multi-upload |

---

## 13. Notification Rules

### Struktur Notifikasi

| Field | Keterangan |
|---|---|
| Ikon | Sesuai jenis notifikasi, di dalam container berwarna |
| Judul | Bold, 14px, maks. 1 baris |
| Deskripsi | Regular, 12px, maks. 2 baris |
| Timestamp | Relative time (2 jam lalu) atau absolut |
| Unread dot | Biru kecil di kanan, hilang saat dibaca |
| CTA link | "Lihat detail" atau langsung link ke halaman terkait |

### Jenis Notifikasi & Ikon

| Jenis | Ikon | Warna Container |
|---|---|---|
| Berkas approved | `check-circle` | Green |
| Berkas rejected | `x-circle` | Red |
| Jadwal published | `calendar-check` | Blue |
| Jadwal rescheduled | `calendar-days` | Orange |
| Penguji changed | `user-group` | Purple |
| Nilai published | `star` | Yellow |
| Revisi due date | `clock` | Orange |
| Revisi approved | `check-badge` | Green |
| Revisi rejected | `exclamation-triangle` | Red |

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

### Dosen Penguji
```
1. Dashboard          → squares-2x2
2. Jadwal Sidang      → calendar-days
3. Mahasiswa Diuji    → users
4. Formulir Sidang    → document-text
5. Notifikasi         → bell
6. Profil             → user-circle
```

### Dosen Pembimbing
```
1. Dashboard                  → squares-2x2
2. Mahasiswa Bimbingan        → users
3. Jadwal Sidang Bimbingan    → calendar-days
4. Form Nilai                 → star
5. Form Revisi                → pencil-square
6. Notifikasi                 → bell
7. Profil                     → user-circle
```

### Kaprodi
```
1. Dashboard             → squares-2x2
2. Kuota Bimbingan       → user-group
3. Monitoring Beban Dosen→ chart-pie
4. Jadwal Sidang         → calendar-days
5. Rekap Sidang          → clipboard-document-list
6. Laporan               → chart-bar
7. Notifikasi            → bell
8. Profil                → user-circle
```

### Staff / Petugas Sidang
```
1. Dashboard              → squares-2x2
2. Jadwal Sidang Hari Ini → calendar
3. Presensi Sidang        → check-badge
4. Dokumen Pendukung      → folder-open
5. Notifikasi             → bell
6. Profil                 → user-circle
```

---

## 15. Page Pattern

Setiap halaman mengikuti urutan komponen:

```
1. Breadcrumb
2. PageHeader
   ├── Page title (h1)
   ├── Page subtitle (p)
   └── Primary action button (jika ada)
3. Summary Cards / Alert Info (opsional)
4. Main Content Card
   ├── Table Header Bar (Search + Filter)
   ├── DataTable / Form / Detail Content
   ├── Empty State (jika kosong)
   └── Pagination
5. Modal / Drawer (triggered dari aksi)
```

### Contoh: Halaman Daftar Sidang (Admin)

```blade
@extends('layouts.app')

@section('content')
<x-breadcrumb :items="[
    ['label' => 'Dashboard', 'url' => route('admin.dashboard')],
    ['label' => 'Penjadwalan Sidang'],
]" />

<x-page-header
    title="Penjadwalan Sidang"
    subtitle="Atur jadwal, ruangan, dan penguji untuk setiap sesi sidang."
>
    <x-button icon="arrow-up-tray" variant="secondary" href="{{ route('admin.jadwal.import') }}">
        Import Excel
    </x-button>
    <x-button icon="plus" variant="primary" href="{{ route('admin.jadwal.create') }}">
        Tambah Jadwal
    </x-button>
</x-page-header>

{{-- Summary cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <x-dashboard-card title="Total Terjadwal" value="48" icon="calendar-days" color="blue" />
    <x-dashboard-card title="Belum Terjadwal" value="12" icon="clock" color="warning" />
    <x-dashboard-card title="Selesai" value="31" icon="check-circle" color="success" />
    <x-dashboard-card title="Reschedule" value="3" icon="arrow-path" color="orange" />
</div>

{{-- Main table --}}
<x-data-table
    :data="$jadwals"
    :filters="$filters"
    empty-title="Belum Ada Jadwal"
    empty-description="Belum ada jadwal sidang yang ditambahkan."
>
    {{-- ... kolom tabel --}}
</x-data-table>
@endsection
```

---

## 16. Responsive Rules

### Desktop (≥ 1280px)
- Sidebar expanded (260px)
- Card grid: 4 kolom
- Tabel penuh, semua kolom tampil
- Modal ukuran medium

### Laptop (≥ 1024px)
- Sidebar expanded atau collapsible
- Card grid: 3–4 kolom
- Tabel penuh

### Tablet (768px – 1023px)
- Sidebar collapsible (collapsed by default)
- Card grid: 2 kolom
- Tabel: horizontal scroll, sembunyikan kolom minor
- Modal full-width atau bottom sheet

### Mobile (< 768px)
- Sidebar: bottom navigation (5 item utama) atau off-canvas drawer
- Card grid: 1 kolom
- Tabel → list card pattern
- Form panjang: action button sticky di bottom
- Modal: bottom sheet (slide up)
- PageHeader: title + button stack vertikal

```css
/* Tailwind responsive helpers */
.sidebar-label { @apply hidden lg:block; }
.col-minor     { @apply hidden md:table-cell; }
.mobile-only   { @apply block lg:hidden; }
```

---

## 17. Accessibility

| Aspek | Standar |
|---|---|
| **Kontras warna** | Min. 4.5:1 untuk teks normal, 3:1 untuk teks besar |
| **Focus ring** | Selalu tampil: `ring-2 ring-blue-500 ring-offset-2` |
| **Keyboard navigation** | Semua interaksi bisa dicapai via keyboard |
| **ARIA labels** | Icon-only button wajib punya `aria-label` atau `title` |
| **Status informasi** | Tidak hanya warna — selalu ada teks label di badge |
| **Font minimum** | 12px untuk caption, 13px untuk tabel |
| **Touch target** | Min. 44×44px untuk semua button interaktif |
| **Form labels** | Selalu `<label for="...">`, tidak hanya placeholder |
| **Error messages** | Terhubung ke input via `aria-describedby` |
| **Loading state** | `aria-busy="true"` + skeleton/spinner |

---

## 18. Tailwind Config Reference

```javascript
// tailwind.config.js
export default {
  content: [
    './resources/**/*.blade.php',
    './resources/**/*.js',
  ],
  theme: {
    extend: {
      fontFamily: {
        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
      },
      colors: {
        brand: {
          navy:    '#0F172A',
          blue:    '#2563EB',
          'blue-light': '#DBEAFE',
        },
      },
      borderRadius: {
        'card':   '16px',
        'button': '10px',
        'input':  '10px',
        'modal':  '20px',
      },
      boxShadow: {
        'card': '0 1px 3px rgba(0,0,0,0.06), 0 1px 2px rgba(0,0,0,0.04)',
        'card-hover': '0 4px 16px rgba(0,0,0,0.08)',
        'modal': '0 20px 60px rgba(0,0,0,0.15)',
      },
    },
  },
  plugins: [
    require('@tailwindcss/forms'),
    require('@tailwindcss/typography'),
  ],
}
```

---

## 19. Naming Conventions

### Blade Components
```
resources/views/components/
├── app-shell.blade.php
├── sidebar.blade.php
├── topbar.blade.php
├── breadcrumb.blade.php
├── page-header.blade.php
├── dashboard-card.blade.php
├── data-table.blade.php
├── search-input.blade.php
├── filter-dropdown.blade.php
├── status-badge.blade.php
├── action-buttons.blade.php
├── form/
│   ├── input.blade.php
│   ├── select.blade.php
│   ├── textarea.blade.php
│   ├── date-picker.blade.php
│   ├── time-picker.blade.php
│   └── file-uploader.blade.php
├── stepper-form.blade.php
├── timeline-progress.blade.php
├── notification-bell.blade.php
├── modal.blade.php
├── drawer.blade.php
├── toast.blade.php
├── alert.blade.php
├── tabs.blade.php
├── pagination.blade.php
├── calendar-view.blade.php
├── empty-state.blade.php
├── loading-skeleton.blade.php
├── audit-log-table.blade.php
└── document-card.blade.php
```

### CSS Class Convention
```
btn-primary     → Primary button
btn-secondary   → Secondary button
btn-danger      → Danger/destructive button
btn-ghost       → Icon-only ghost button
card            → Base card (.bg-white .rounded-2xl .border .border-slate-200)
badge-[status]  → Status badge
```

---

## 20. Output Design Summary

Dokumen ini menjadi **satu-satunya referensi desain** untuk seluruh prompt role berikutnya. Setiap halaman baru yang dibuat harus:

1. ✅ Menggunakan color palette dari Section 3
2. ✅ Menggunakan typography scale dari Section 4
3. ✅ Mengikuti layout system dari Section 5
4. ✅ Menggunakan komponen dari Section 6
5. ✅ Menggunakan StatusBadge dari Section 7
6. ✅ Mengikuti sidebar rules dari Section 8
7. ✅ Mengikuti page pattern dari Section 15
8. ✅ Mengikuti responsive rules dari Section 16
9. ✅ Memeriksa accessibility dari Section 17

> **Catatan untuk developer:** Setiap kali membuat halaman baru untuk role apapun, selalu rujuk `design.md` ini terlebih dahulu. Konsistensi komponen > kreativitas individual per halaman.

---

*Sidang Management System — Design Guideline v1.0.0*  
*Institut Teknologi PLN · ITCC · 2025*