<?php

namespace App\Services;

use App\Models\CapitalGrant;
use App\Models\User;
use App\Support\Format;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CapitalService
{
    public function __construct(private AuditService $audit) {}

    /** The only place capital_cents changes, so it always equals the sum of the grants. */
    public function grant(User $investor, int $cents, User $admin, ?string $note = null): CapitalGrant
    {
        if ($cents <= 0 || $investor->isAdmin()) {
            throw new InvalidArgumentException('Capital additions are positive amounts for investors only.');
        }

        return DB::transaction(function () use ($investor, $cents, $admin, $note) {
            $grant = CapitalGrant::create([
                'user_id' => $investor->id,
                'amount_cents' => $cents,
                'note' => $note ?: null,
                'created_by' => $admin->id,
            ]);
            User::whereKey($investor->id)->increment('capital_cents', $cents);
            $investor->refresh();
            $this->audit->log($admin, 'capital_added', $investor->email.' +'.Format::money($cents));

            return $grant;
        });
    }
}
