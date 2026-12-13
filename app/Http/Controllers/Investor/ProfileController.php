<?php

namespace App\Http\Controllers\Investor;

use App\Http\Controllers\Controller;
use App\Services\BudgetService;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request, BudgetService $budget)
    {
        return view('investor.profile', [
            'budget' => $budget->for($request->user()),
            'grants' => $request->user()->capitalGrants()->get(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate(['is_anonymous' => ['required', 'boolean']], ['required' => __('app.errors.required')]);
        $request->user()->update($data);

        return back()->with('status', __('app.profile.saved'));
    }
}
