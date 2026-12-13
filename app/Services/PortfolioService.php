<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Investment;
use App\Models\InvestmentItem;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Collection;

/** Read-only figures derived from a set of investment items. */
class PortfolioService
{
    /** @return Collection<int, InvestmentItem> */
    public function items(User $user, array $statuses): Collection
    {
        return InvestmentItem::with('project.category')
            ->whereIn('investment_id', Investment::where('user_id', $user->id)->whereIn('status', $statuses)->select('id'))
            ->get();
    }

    /** One row per project, largest first. */
    public function byProject(Collection $items): Collection
    {
        return $items->groupBy('project_id')
            ->map(fn (Collection $g) => ['project' => $g->first()->project, 'cents' => $g->sum('amount_cents')])
            ->sortByDesc('cents')
            ->values();
    }

    /** Share of each category in the money placed. */
    public function mix(Collection $items): Collection
    {
        $total = $items->sum('amount_cents');

        return $items->groupBy(fn ($i) => $i->project->category_id)
            ->map(fn (Collection $g) => [
                'category' => $g->first()->project->category,
                'cents' => $g->sum('amount_cents'),
                'share' => $total ? $g->sum('amount_cents') / $total * 100 : 0,
            ])
            ->sortByDesc('cents')
            ->values();
    }

    /** Average PAST return of the chosen categories, weighted by amount. Not a forecast. */
    public function weightedReturn(Collection $items): ?float
    {
        $total = $items->sum('amount_cents');

        return $total
            ? round($items->sum(fn ($i) => $i->amount_cents * $i->project->category->historical_return) / $total, 1)
            : null;
    }

    public function suggestions(User $user, int $limit = 3): Collection
    {
        $taken = $this->items($user, Investment::COMMITTED)->pluck('project_id')->unique();

        return Project::active()->whereNotIn('id', $taken)->orderByDesc('progress')->limit($limit)->get();
    }

    /** Requested amounts per calendar month for the last six months. */
    public function overTime(User $user): Collection
    {
        $requests = $user->investments()->where('submitted_at', '>=', now()->startOfMonth()->subMonthsNoOverflow(5))->get();

        return collect(range(5, 0))->map(function (int $back) use ($requests) {
            $month = now()->startOfMonth()->subMonthsNoOverflow($back);

            return [
                'month' => $month,
                'cents' => $requests->filter(fn ($r) => $r->submitted_at->isSameMonth($month))->sum('total_cents'),
            ];
        });
    }

    public function statusCounts(User $user): array
    {
        $counts = Investment::where('user_id', $user->id)->groupBy('status')->selectRaw('status, COUNT(*) as n')->pluck('n', 'status');

        return collect(Investment::STATUSES)->mapWithKeys(fn ($s) => [$s => (int) ($counts[$s] ?? 0)])->all();
    }

    public function categories(): Collection
    {
        return Category::orderBy('sort')->get();
    }
}
