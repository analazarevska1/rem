<?php

namespace App\Http\Controllers\Investor;

use App\Http\Controllers\Controller;
use App\Models\Investment;
use App\Services\BudgetService;
use App\Services\PortfolioService;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function __invoke(Request $request, BudgetService $budget, PortfolioService $portfolio)
    {
        $user = $request->user();
        $items = $portfolio->items($user, Investment::COMMITTED);

        return view('investor.analytics', [
            'budget' => $budget->for($user),
            'mix' => $portfolio->mix($items),
            'weighted' => $portfolio->weightedReturn($items),
            'categories' => $portfolio->categories(),
            'byProject' => $portfolio->byProject($items),
            'months' => $portfolio->overTime($user),
            'counts' => $portfolio->statusCounts($user),
        ]);
    }
}
