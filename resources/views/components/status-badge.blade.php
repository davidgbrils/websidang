@props(['status', 'text' => null])

@php
    $labels = [
        'draft' => 'Draft',
        'diajukan' => 'Diajukan',
        'revisi_berkas' => 'Revisi Berkas',
        'tervalidasi' => 'Tervalidasi',
        'dibatalkan' => 'Dibatalkan',
        'scheduled' => 'Scheduled',
        'published' => 'Published',
        'rescheduled' => 'Rescheduled',
        'cancelled' => 'Cancelled',
        'ongoing' => 'Ongoing',
        'clear' => 'Clear',
        'finalized' => 'Finalized',
        'not_started' => 'Not Started',
        'draft_form' => 'Draft Form',
        'submitted' => 'Submitted',
        'locked' => 'Locked',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
        'pending' => 'Pending',
        'pending_review' => 'Pending Review',
        'on_time' => 'On Time',
        'late' => 'Late',
        'active' => 'Active',
    ];
    $rawStatus = filled($status) ? (string) $status : 'unknown';
    $statusKey = strtolower(str_replace([' ', '-'], '_', $rawStatus));
    $statusText = $text ?? ($labels[$statusKey] ?? ucfirst(str_replace('_', ' ', $rawStatus)));
    $statusLower = strtolower(str_replace('_', ' ', $statusKey));

    $type = 'disabled'; // default
    
    // Success types
    if (in_array($statusLower, ['approved', 'success', 'published', 'on time', 'tervalidasi', 'clear', 'active'])) {
        $type = 'success';
    } 
    // Warning types
    elseif (in_array($statusLower, ['pending', 'draft', 'warning', 'pending review', 'diajukan', 'draft form', 'scheduled', 'ongoing'])) {
        $type = 'warning';
    } 
    // Danger types
    elseif (in_array($statusLower, ['rejected', 'error', 'late', 'dibatalkan', 'cancelled', 'revisi berkas'])) {
        $type = 'danger';
    } 
    // Info types
    elseif (in_array($statusLower, ['info', 'notification', 'active'])) {
        $type = 'info';
    } 
    // Analytics types
    elseif (in_array($statusLower, ['analytics', 'finalized'])) {
        $type = 'analytics';
    }

    $colorClasses = [
        'success' => 'bg-green-100 text-success border-green-200',
        'warning' => 'bg-yellow-100 text-warning border-yellow-200',
        'danger' => 'bg-red-100 text-danger border-red-200',
        'info' => 'bg-blue-100 text-info border-blue-200',
        'analytics' => 'bg-purple-100 text-analytics border-purple-200',
        'disabled' => 'bg-gray-100 text-gray-500 border-gray-200',
    ];

    $class = $colorClasses[$type] ?? $colorClasses['disabled'];
@endphp

<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border {{ $class }}">
    {{ $statusText }}
</span>
