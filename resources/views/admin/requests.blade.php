@php use App\Support\Format; @endphp
<x-layout :title="__('app.admin.requests_title')" page="admin-requests">
    <h1>{{ __('app.admin.requests_title') }}</h1>
    <h2>{{ __('app.admin.waiting') }}</h2>
    @forelse ($waiting as $request)
        <article class="card pad review">
            <div class="section-head">
                <div><h3>{{ $request->user->name }}</h3>
                    <p class="muted">{{ $request->title ?: __('app.requests.untitled', ['id' => $request->id]) }} · {{ Format::date($request->submitted_at) }}</p></div>
                <p class="big money">{{ Format::money($request->total_cents) }}</p>
            </div>
            <dl class="facts inline-facts">
                <div><dt>{{ __('app.admin.investor_capital') }}</dt><dd class="money">{{ Format::money($budgets[$request->user_id]['capital']) }}</dd></div>
                <div><dt>{{ __('app.admin.investor_committed') }}</dt><dd class="money">{{ Format::money($budgets[$request->user_id]['invested'] + $budgets[$request->user_id]['pending']) }}</dd></div>
            </dl>
            <ul class="rows">
                @foreach ($request->items as $item)
                    <li class="row">
                        <img src="{{ $item->project->imageUrl('thumb') }}" alt="{{ __('app.photo.project', ['project' => $item->project->name]) }}" width="300" height="200" loading="lazy">
                        <span class="row-main"><b>{{ $item->project->name }}</b><span class="muted">{{ $item->project->location }}</span></span>
                        <span class="row-end money">{{ Format::money($item->amount_cents) }}</span>
                    </li>
                @endforeach
            </ul>
            <form method="post" action="{{ route('admin.requests.review', $request) }}" class="form-row">
                @csrf
                <label class="field grow"><span>{{ __('app.admin.decision_note') }} <small class="muted">({{ __('app.common.optional') }})</small></span><input type="text" name="note" maxlength="500"></label>
                <button class="btn" type="submit" name="decision" value="approve">{{ __('app.admin.approve') }}</button>
                <button class="btn ghost danger" type="submit" name="decision" value="decline">{{ __('app.admin.decline') }}</button>
            </form>
        </article>
    @empty
        <p class="card pad muted">{{ __('app.admin.none_waiting') }}</p>
    @endforelse

    <h2>{{ __('app.admin.history') }}</h2>
    @if ($reviewed->isEmpty())
        <p class="card pad muted">{{ __('app.admin.none_reviewed') }}</p>
    @else
        <div class="card table-wrap">
            <table>
                <thead><tr><th>{{ __('app.admin.investor') }}</th><th>{{ __('app.admin.request') }}</th><th class="num">{{ __('app.common.amount') }}</th><th>{{ __('app.common.status') }}</th><th>{{ __('app.common.date') }}</th><th>{{ __('app.common.note') }}</th></tr></thead>
                <tbody>
                @foreach ($reviewed as $request)
                    <tr>
                        <td>{{ $request->user->name }}</td>
                        <td>{{ $request->title ?: __('app.requests.untitled', ['id' => $request->id]) }}</td>
                        <td class="num money">{{ Format::money($request->total_cents) }}</td>
                        <td><x-status-chip :status="$request->status" /></td>
                        <td>{{ Format::date($request->reviewed_at ?? $request->updated_at) }}</td>
                        <td>{{ $request->admin_note }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-layout>
