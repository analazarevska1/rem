<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;

class AccountService
{
    public function __construct(private AuditService $audit) {}

    public function setActive(User $user, bool $active, User $admin): void
    {
        $user->forceFill(['is_active' => $active, 'remember_token' => null])->save();

        if (! $active) {
            $this->endSessions($user);
        }

        $this->audit->log($admin, $active ? 'account_enabled' : 'account_disabled', $user->email);
    }

    public function endSessions(User $user, ?string $except = null): void
    {
        DB::table(config('session.table'))
            ->where('user_id', $user->id)
            ->when($except, fn ($q) => $q->where('id', '!=', $except))
            ->delete();
    }
}
