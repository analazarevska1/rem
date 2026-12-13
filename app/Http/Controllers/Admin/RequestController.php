<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Investment;
use App\Services\BudgetService;
use App\Services\InvestmentService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RequestController extends Controller
{
    public function index(BudgetService $budget)
    {
        $waiting = Investment::with(['user', 'items.project'])->where('status', Investment::PENDING)->oldest('submitted_at')->get();

        return view('admin.requests', [
            'waiting' => $waiting,
            'budgets' => $waiting->pluck('user')->unique('id')->mapWithKeys(fn ($u) => [$u->id => $budget->for($u)]),
            'reviewed' => Investment::with('user')->where('status', '!=', Investment::PENDING)->latest('updated_at')->limit(50)->get(),
        ]);
    }

    public function review(Request $request, Investment $investment, InvestmentService $investments)
    {
        $data = $request->validate(
            ['decision' => ['required', Rule::in(['approve', 'decline'])], 'note' => ['nullable', 'string', 'max:500']],
            ['required' => __('app.errors.required'), 'in' => __('app.errors.required'), 'max' => __('app.errors.too_long')],
        );

        $approve = $data['decision'] === 'approve';
        $investments->review($investment, $request->user(), $approve, $data['note'] ?? null);

        return redirect()->route('admin.requests')->with('status', __($approve ? 'app.admin.approved' : 'app.admin.declined'));
    }
}
