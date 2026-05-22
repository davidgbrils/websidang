# Developer Handoff Notes - Sidang Management System (SMS)

## Global Styling
- **Framework:** Tailwind CSS
- **Font:** Plus Jakarta Sans
- **Colors:** 
  - Primary: Blue #2563EB
  - Sidebar: Navy #0F172A
  - Background: Slate #F8FAFC
- **Border Radius:** 
  - Card: 16px (rounded-2xl)
  - Buttons/Inputs: 10px

## Key Shared Components
- **SideNavBar:** 260px width, role-based menu items, persistent bottom profile.
- **TopNavBar:** Fixed height 64px, breadcrumbs, search bar, notification bell.
- **DataTable:** Includes search, status filters, and action icons. Row hover: bg-slate-50.
- **StatusBadge:** standard key-color mapping (e.g., 'scheduled' = blue, 'published' = green).

## Page States & Behavior
- **Loading:** Use Skeleton Screen pattern for tables and dashboard cards.
- **Empty:** Use Illustration + Text + Primary CTA pattern.
- **Error:** Inline validation for forms, toast notifications for system errors.
- **Responsive:** 
  - Desktop: Sidebar expanded.
  - Tablet: Sidebar collapsed to icons.
  - Mobile: Bottom navigation for Mahasiswa role; others focus on simplified lists.

## Data Mapping
- **Jadwal Sidang:** Needs integration with a calendar library (e.g., FullCalendar).
- **Forms:** Use Livewire/Alpine.js for real-time validation and dynamic component scoring.
