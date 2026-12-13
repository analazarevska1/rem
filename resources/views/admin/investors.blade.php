@php use App\Support\Format; @endphp
<x-layout :title="__('app.admin.investors_title')" page="admin-investors">
    <h1>{{ __('app.admin.investors_title') }}</h1>

    @if ($invite = session('invitation'))
        <section class="card pad invite">
            <h2>{{ __('app.admin.link_ready', ['email' => $invite['email']]) }}</h2>
            <p>{{ $invite['sent'] ? ($mailIsLogged ? __('app.admin.mail_logged') : __('app.admin.mail_sent')) : __('app.admin.mail_failed') }}</p>
            <div class="invite-row">
                <a class="btn" id="invite-link" href="{{ $invite['link'] }}" target="_blank" rel="noopener">{{ __('app.admin.link_label') }}</a>
                <button type="button" class="btn ghost" data-copy="invite-link" data-copied="{{ __('app.common.copied') }}">{{ __('app.common.copy') }}</button>
            </div>
            <p class="muted small">{{ __('app.admin.link_hint') }}</p>
        </section>
    @elseif ($mailIsLogged)
        <p class="notice">{{ __('app.admin.mail_logged') }}</p>
    @endif

    <section class="card pad">
        <h2>{{ __('app.admin.create_title') }}</h2>
        <form method="post" action="{{ route('admin.investors.store') }}" class="form-row">
            @csrf
            <label class="field"><span>{{ __('app.common.name') }}</span><input type="text" name="name" value="{{ old('name') }}" maxlength="120" required></label>
            <label class="field"><span>{{ __('app.common.email') }}</span><input type="email" name="email" value="{{ old('email') }}" required></label>
            <label class="field"><span>{{ __('app.admin.first_capital') }}</span><input type="number" name="capital" value="{{ old('capital') }}" min="1" step="1" inputmode="numeric" data-capital-input></label>
            <label class="field"><span>{{ __('app.admin.role') }}</span>
                <select name="role" data-role>
                    @foreach (['investor', 'admin'] as $role)
                        <option value="{{ $role }}" @selected(old('role') === $role)>{{ __('app.role.'.$role) }}</option>
                    @endforeach
                </select></label>
            <button class="btn" type="submit">{{ __('app.admin.create') }}</button>
        </form>
        <p class="muted small">{{ __('app.admin.capital_hint') }}</p>
    </section>

    <section>
        <h2>{{ __('app.admin.accounts') }}</h2>
        <div class="card table-wrap">
            <table>
                <thead><tr>
                    <th>{{ __('app.admin.account') }}</th><th>{{ __('app.admin.state') }}</th><th class="num">{{ __('app.admin.capital_total') }}</th>
                    <th class="num">{{ __('app.admin.committed') }}</th><th class="num">{{ __('app.admin.requests_count') }}</th>
                    <th>{{ __('app.admin.add_capital') }}</th><th>{{ __('app.admin.actions') }}</th>
                </tr></thead>
                <tbody>
                @foreach ($users as $account)
                    <tr>
                        <td><b>{{ $account->name }}</b><span class="muted">{{ $account->email }}</span>@if ($account->isAdmin())<span class="muted">{{ __('app.role.admin') }}</span>@endif</td>
                        <td><span class="chip chip-{{ $account->state() }}">{{ __('app.state.'.$account->state()) }}</span></td>
                        @if ($account->isAdmin())
                            <td class="num">—</td><td class="num">—</td><td class="num">—</td><td>—</td>
                        @else
                            <td class="num"><span class="money">{{ Format::money($account->capital_cents) }}</span><span class="muted">{{ __('app.admin.additions_count', ['count' => $account->capital_grants_count]) }}</span></td>
                            <td class="num money">{{ Format::money((int) $account->committed_cents) }}</td>
                            <td class="num">{{ $account->investments_count }}</td>
                            <td>
                                <form method="post" action="{{ route('admin.investors.capital', $account) }}" class="inline">
                                    @csrf
                                    <input type="number" name="amount" min="1" step="1" inputmode="numeric" required aria-label="{{ __('app.admin.amount_to_add') }}" placeholder="{{ __('app.admin.amount_to_add') }}">
                                    <input type="text" name="note" maxlength="120" aria-label="{{ __('app.common.note') }}" placeholder="{{ __('app.common.note') }}">
                                    <button class="btn small" type="submit">{{ __('app.admin.add_capital') }}</button>
                                </form>
                            </td>
                        @endif
                        <td>
                            <div class="inline actions-cell">
                                @if (! $account->joined_at && $account->is_active)
                                    <form method="post" action="{{ route('admin.investors.resend', $account) }}">@csrf<button class="btn ghost small" type="submit">{{ __('app.admin.resend') }}</button></form>
                                @endif
                                @unless ($account->is(auth()->user()))
                                    <form method="post" action="{{ route('admin.investors.toggle', $account) }}" @if ($account->is_active) data-confirm="{{ __('app.admin.disable_confirm') }}" @endif>
                                        @csrf<button class="btn ghost small" type="submit">{{ $account->is_active ? __('app.admin.disable') : __('app.admin.enable') }}</button>
                                    </form>
                                @endunless
                            </div>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <section>
        <h2>{{ __('app.admin.activity') }}</h2>
        @if ($logs->isEmpty())
            <p class="card pad muted">{{ __('app.admin.no_activity') }}</p>
        @else
            <ul class="card rows log">
                @foreach ($logs as $log)
                    <li class="row">
                        <span class="row-main"><b>{{ __('app.audit.'.$log->action) }}</b><span class="muted">{{ $log->subject }}</span></span>
                        <span class="row-end muted small">{{ $log->user?->name }} · {{ Format::date($log->created_at) }}</span>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
</x-layout>
