<?php

namespace App\Http\Controllers\Investor;

use App\Http\Controllers\Controller;
use App\Models\Investment;
use App\Services\BudgetService;
use App\Services\PortfolioService;
use Illuminate\Http\Request;

class OverviewController extends Controller
{
    public function __invoke(Request $request, BudgetService $budget, PortfolioService $portfolio)
    {
        $user = $request->user();
        $approved = $portfolio->items($user, [Investment::APPROVED]);

        return view('investor.overview', [
            'budget' => $budget->for($user),
            'grants' => $user->capitalGrants()->limit(3)->get(),
            'holdings' => $portfolio->byProject($approved),
            'weighted' => $portfolio->weightedReturn($approved),
            'recent' => $user->investments()->withCount('items')->limit(3)->get(),
            'suggestions' => $portfolio->suggestions($user),
        ]);
    }
}
