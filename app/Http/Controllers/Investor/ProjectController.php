<?php

namespace App\Http\Controllers\Investor;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Services\BudgetService;
use App\Services\PortfolioService;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function __construct(private BudgetService $budget) {}

    public function index(Request $request, PortfolioService $portfolio)
    {
        $status = $request->query('status') === Project::COMPLETED ? Project::COMPLETED : Project::ACTIVE;

        return view('investor.projects.index', [
            'budget' => $this->budget->for($request->user()),
            'status' => $status,
            'projects' => Project::where('status', $status)->orderBy('id')->get(),
            'counts' => Project::groupBy('status')->selectRaw('status, COUNT(*) as n')->pluck('n', 'status'),
            'categories' => $portfolio->categories(),
        ]);
    }

    public function show(Request $request, Project $project)
    {
        return view('investor.projects.show', [
            'budget' => $this->budget->for($request->user()),
            'project' => $project,
        ]);
    }
}
