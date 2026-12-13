<?php

namespace App\Services;

use App\Models\Investment;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InvestmentService
{
    public const MAX_PROJECTS = 20;

    public function __construct(private BudgetService $budget, private AuditService $audit) {}

    /**
     * Create or update a pending request.
     *
     * @param  array<int|string, int|string|null>  $amounts  project id => whole euros
     */
    public function save(User $user, array $amounts, ?string $title, ?Investment $investment = null): Investment
    {
        // The transaction is IMMEDIATE (config/database.php), so the budget check and the write are atomic.
        return DB::transaction(function () use ($user, $amounts, $title, $investment) {
            if ($investment) {
                $investment = Investment::lockForUpdate()->findOrFail($investment->id);
                $this->assertPending($investment);
            }

            $items = collect($amounts)
                ->map(fn ($euros) => (int) $euros * 100)
                ->filter(fn (int $cents) => $cents > 0);

            if ($items->isEmpty()) {
                $this->fail('app.errors.nothing_placed');
            }
            if ($items->count() > self::MAX_PROJECTS) {
                $this->fail('app.errors.too_many_projects', ['max' => self::MAX_PROJECTS]);
            }
            if (Project::active()->whereIn('id', $items->keys())->count() !== $items->count()) {
                $this->fail('app.errors.project_unavailable');
            }

            $total = $items->sum();
            if ($total > $this->budget->for($user, $investment)['free']) {
                $this->fail('app.errors.over_budget');
            }

            $data = ['title' => $title ?: null, 'total_cents' => $total, 'submitted_at' => now()];

            if ($investment) {
                $investment->update($data);
                $investment->items()->delete();
            } else {
                $investment = Investment::create($data + ['user_id' => $user->id, 'status' => Investment::PENDING]);
            }

            foreach ($items as $projectId => $cents) {
                $investment->items()->create(['project_id' => $projectId, 'amount_cents' => $cents]);
            }

            return $investment;
        });
    }

    public function cancel(Investment $investment): void
    {
        $this->transition($investment, ['status' => Investment::CANCELLED]);
    }

    public function review(Investment $investment, User $admin, bool $approve, ?string $note): void
    {
        DB::transaction(function () use ($investment, $admin, $approve, $note) {
            $this->transition($investment, [
                'status' => $approve ? Investment::APPROVED : Investment::DECLINED,
                'reviewed_at' => now(),
                'reviewed_by' => $admin->id,
                'admin_note' => $note ?: null,
            ]);
            $this->audit->log($admin, $approve ? 'request_approved' : 'request_declined', "#{$investment->id} {$investment->user->email}");
        });
    }

    private function transition(Investment $investment, array $changes): void
    {
        // Conditional update: a request that was reviewed a moment ago cannot be changed again.
        $changed = Investment::whereKey($investment->id)->where('status', Investment::PENDING)->update($changes);

        if (! $changed) {
            $this->fail('app.errors.locked');
        }
    }

    private function assertPending(Investment $investment): void
    {
        if (! $investment->isPending()) {
            $this->fail('app.errors.locked');
        }
    }

    private function fail(string $key, array $replace = []): never
    {
        throw ValidationException::withMessages(['amounts' => __($key, $replace)]);
    }
}
