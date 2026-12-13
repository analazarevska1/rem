<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Investment;
use App\Models\User;
use App\Services\AccountService;
use App\Services\AuditService;
use App\Services\CapitalService;
use App\Services\InvitationService;
use App\Support\Format;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class InvestorController extends Controller
{
    public function index()
    {
        return view('admin.investors', [
            'users' => User::query()
                ->withCount(['capitalGrants', 'investments'])
                ->withSum(['investments as committed_cents' => fn ($q) => $q->whereIn('status', Investment::COMMITTED)], 'total_cents')
                ->orderBy('role', 'desc')->orderBy('name')
                ->get(),
            'logs' => AuditLog::with('user')->latest('created_at')->latest('id')->limit(30)->get(),
            'mailIsLogged' => config('mail.default') === 'log',
        ]);
    }

    public function store(Request $request, InvitationService $invitations)
    {
        $request->merge(['email' => mb_strtolower(trim((string) $request->input('email')))]);
        $data = $request->validate(
            [
                'name' => ['required', 'string', 'max:120'],
                'email' => ['required', 'email', 'max:190', 'unique:users,email'],
                'role' => ['required', Rule::in([User::INVESTOR, User::ADMIN])],
                'capital' => ['exclude_unless:role,investor', 'required', 'integer', 'min:1', 'max:1000000000'],
            ],
            $this->messages(),
        );

        $result = $invitations->create($request->user(), $data['name'], $data['email'], $data['role'], (int) ($data['capital'] ?? 0) * 100);

        return redirect()->route('admin.investors')->with('invitation', $this->flash($result['user'], $result));
    }

    public function addCapital(Request $request, User $user, CapitalService $capital)
    {
        abort_if($user->isAdmin(), 404);
        $data = $request->validate(
            ['amount' => ['required', 'integer', 'min:1', 'max:1000000000'], 'note' => ['nullable', 'string', 'max:120']],
            $this->messages(),
        );

        $capital->grant($user, (int) $data['amount'] * 100, $request->user(), $data['note'] ?? null);

        return redirect()->route('admin.investors')->with('status', __('app.admin.capital_added', [
            'amount' => Format::money((int) $data['amount'] * 100),
            'name' => $user->name,
        ]));
    }

    public function resend(Request $request, User $user, InvitationService $invitations, AuditService $audit)
    {
        // A joined user must not get a new link: that would be a silent password reset.
        abort_if($user->joined_at !== null || ! $user->is_active, 404);

        $result = $invitations->send($user);
        $audit->log($request->user(), 'invitation_resent', $user->email);

        return redirect()->route('admin.investors')->with('invitation', $this->flash($user, $result));
    }

    public function toggle(Request $request, User $user, AccountService $accounts)
    {
        abort_if($user->is($request->user()), 403);
        $accounts->setActive($user, ! $user->is_active, $request->user());

        return redirect()->route('admin.investors')->with('status', __('app.admin.account_updated'));
    }

    private function flash(User $user, array $result): array
    {
        return ['email' => $user->email, 'link' => $result['link'], 'sent' => $result['sent']];
    }

    private function messages(): array
    {
        return [
            'required' => __('app.errors.required'),
            'email' => __('app.errors.email'),
            'unique' => __('app.errors.email_taken'),
            'in' => __('app.errors.required'),
            'integer' => __('app.errors.whole_euros'),
            'capital.min' => __('app.errors.positive'),
            'amount.min' => __('app.errors.positive'),
            'capital.max' => __('app.errors.too_large'),
            'amount.max' => __('app.errors.too_large'),
            'max' => __('app.errors.too_long'),
        ];
    }
}
