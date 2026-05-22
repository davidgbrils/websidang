<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class AuditLogService
{
    public function record(string $action, ?Model $auditable = null, array $before = [], array $after = [], array $metadata = [], ?Request $request = null): AuditLog
    {
        return AuditLog::create([
            'user_id' => auth()->id(),
            'role' => auth()->user()?->primaryRole(),
            'action' => $action,
            'module' => str($action)->before('.')->toString(),
            'description' => $metadata['description'] ?? null,
            'auditable_type' => $auditable ? $auditable::class : null,
            'auditable_id' => $auditable?->getKey(),
            'before' => $before ?: null,
            'after' => $after ?: null,
            'old_values' => $before ?: null,
            'new_values' => $after ?: null,
            'metadata' => $metadata ?: null,
            'ip_address' => $request?->ip(),
            'user_agent' => $request?->userAgent(),
        ]);
    }
}
