<?php

namespace App\Services;

use App\Models\Investment;
use App\Models\User;

/** free = capital - (pending + approved). All values are integer cents. */
class BudgetService
{
    /**
     * @return array{capital:int, invested:int, pending:int, free:int}
     */
    public function for(User $user, ?Investment $editing = null): array
    {
        $sums = Investment::query()
            ->where('user_id', $user->id)
            ->whereIn('status', Investment::COMMITTED)
            ->when($editing, fn ($q) => $q->whereKeyNot($editing->id))
            ->groupBy('status')
            ->selectRaw('status, SUM(total_cents) as total')
            ->pluck('total', 'status');

        $capital = (int) User::whereKey($user->id)->value('capital_cents');
        $invested = (int) ($sums[Investment::APPROVED] ?? 0);
        $pending = (int) ($sums[Investment::PENDING] ?? 0);

        return [
            'capital' => $capital,
            'invested' => $invested,
            'pending' => $pending,
            'free' => max(0, $capital - $invested - $pending),
        ];
    }
}
