<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\User;

class AuditService
{
    public function log(User $admin, string $action, string $subject): void
    {
        AuditLog::create(['user_id' => $admin->id, 'action' => $action, 'subject' => $subject]);
    }
}
