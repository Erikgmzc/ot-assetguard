<?php

namespace App\Services;

use App\Models\AuditLog;
use Illuminate\Database\Eloquent\Model;

class AuditLogger
{
    public static function record(string $action, ?Model $target = null, array $details = []): void
    {
        AuditLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'target_type' => $target ? class_basename($target) : 'Inventory',
            'target_id' => $target ? $target->getKey() : 0,
            'ip_origin' => request()->ip(),
            'details' => $details,
        ]);
    }
}