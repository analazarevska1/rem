<?php

namespace App\Http\Controllers\Investor;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveInvestmentRequest;
use App\Models\Investment;
use App\Models\Project;
use App\Services\BudgetService;
use App\Services\InvestmentService;
use App\Services\PortfolioService;
use Illuminate\Http\Request;

class InvestmentController extends Controller
{
    public function __construct(
        private InvestmentService $investments,
        private BudgetService $budget,
        private PortfolioService $portfolio,
    ) {}

    public function index(Request $request)
    {
        return view('investor.investments.index', [
            'budget' => $this->budget->for($request->user()),
            'investments' => $request->user()->investments()->withCount('items')->get(),
        ]);
    }

    public function create(Request $request)
    {
        return $this->builder($request, null);
    }

    public function edit(Request $request, int $id)
    {
        $investment = $this->own($request, $id);

        if (! $investment->isPending()) {
            return redirect()->route('investments.show', $investment)->withErrors(['amounts' => __('app.errors.locked')]);
        }

        return $this->builder($request, $investment);
    }

    public function store(SaveInvestmentRequest $request)
    {
        $investment = $this->investments->save($request->user(), $request->validated('amounts') ?? [], $request->validated('title'));

        return redirect()->route('investments.show', $investment)->with('status', __('app.invest.sent'));
    }

    public function update(SaveInvestmentRequest $request, int $id)
    {
        $investment = $this->own($request, $id);
        $this->investments->save($request->user(), $request->validated('amounts') ?? [], $request->validated('title'), $investment);

        return redirect()->route('investments.show', $investment)->with('status', __('app.invest.updated'));
    }

    public function show(Request $request, int $id)
    {
        $investment = $this->own($request, $id)->load('items.project.category');

        return view('investor.investments.show', [
            'budget' => $this->budget->for($request->user()),
            'investment' => $investment,
            'mix' => $this->portfolio->mix($investment->items),
            'weighted' => $this->portfolio->weightedReturn($investment->items),
        ]);
    }

    public function cancel(Request $request, int $id)
    {
        $this->investments->cancel($this->own($request, $id));

        return redirect()->route('investments.index')->with('status', __('app.invest.cancelled'));
    }

    /** Someone else's request is a 404, never a 403, so ids cannot be probed. */
    private function own(Request $request, int $id): Investment
    {
        return Investment::where('user_id', $request->user()->id)->findOrFail($id);
    }

    private function builder(Request $request, ?Investment $investment)
    {
        $budget = $this->budget->for($request->user(), $investment);

        return view('investor.invest', [
            'budget' => $budget,
            'investment' => $investment,
            'projects' => Project::active()->orderBy('id')->get(),
            'categories' => $this->portfolio->categories(),
            'amounts' => $investment
                ? $investment->items()->pluck('amount_cents', 'project_id')->map(fn ($c) => intdiv((int) $c, 100))->all()
                : [],
            'preselected' => $request->query('project'),
        ]);
    }
}
