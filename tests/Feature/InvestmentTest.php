<?php

namespace Tests\Feature;

use App\Models\Investment;
use App\Models\Project;
use App\Models\User;
use App\Services\BudgetService;

class InvestmentTest extends PortalTestCase
{
    private User $investor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->investor = $this->makeUser('inv@test.test', User::INVESTOR, 10000);
    }

    private function free(): int
    {
        return app(BudgetService::class)->for($this->investor)['free'];
    }

    public function test_request_above_free_capital_is_rejected(): void
    {
        $this->actingAs($this->investor)->post(route('invest.store'), ['amounts' => $this->amounts(6000, 4001)])
            ->assertSessionHasErrors('amounts');
        $this->assertSame(0, Investment::count());
    }

    public function test_empty_completed_and_negative_requests_are_rejected(): void
    {
        $completed = Project::where('status', 'completed')->value('id');

        foreach ([[], $this->amounts(0), [$completed => 100], [999999 => 100], $this->amounts(-5)] as $amounts) {
            $this->actingAs($this->investor)->post(route('invest.store'), ['amounts' => $amounts])->assertSessionHasErrors();
        }
        $this->assertSame(0, Investment::count());
    }

    public function test_more_than_twenty_projects_are_rejected(): void
    {
        $base = Project::active()->first()->getAttributes();
        unset($base['id']);
        foreach (range(1, 21) as $i) {
            Project::create(['slug' => "extra-{$i}", 'gallery' => null] + $base);
        }
        $amounts = Project::active()->limit(21)->pluck('id')->mapWithKeys(fn ($id) => [$id => 1])->all();

        $this->actingAs($this->investor)->post(route('invest.store'), ['amounts' => $amounts])->assertSessionHasErrors('amounts');
        $this->assertSame(0, Investment::count());
    }

    public function test_saved_request_records_exact_projects_and_amounts(): void
    {
        $amounts = $this->amounts(1234, 0, 4321);
        $this->actingAs($this->investor)->post(route('invest.store'), ['title' => 'Mine', 'amounts' => $amounts]);

        $investment = Investment::firstOrFail();
        $this->assertSame(555500, $investment->total_cents);
        $this->assertSame(
            collect($amounts)->filter()->map(fn ($e) => $e * 100)->all(),
            $investment->items()->orderBy('project_id')->pluck('amount_cents', 'project_id')->all(),
        );
    }

    public function test_budget_counts_pending_and_approved_and_cancel_frees_money(): void
    {
        $first = $this->place($this->investor, 6000);
        $this->actingAs($this->admin)->post(route('admin.requests.review', $first), ['decision' => 'approve']);
        $second = $this->place($this->investor, 3000);
        $this->assertSame(100000, $this->free());

        $this->actingAs($this->investor)->post(route('invest.store'), ['amounts' => $this->amounts(1001)])->assertSessionHasErrors('amounts');

        $this->actingAs($this->investor)->post(route('investments.cancel', $second))->assertRedirect();
        $this->assertSame(400000, $this->free());
    }

    public function test_declined_request_frees_money(): void
    {
        $investment = $this->place($this->investor, 10000);
        $this->actingAs($this->admin)->post(route('admin.requests.review', $investment), ['decision' => 'decline', 'note' => 'Not now']);
        $this->assertSame(1000000, $this->free());
        $this->actingAs($this->investor)->get(route('investments.show', $investment->id))->assertSee('Not now');
    }

    public function test_editing_does_not_count_the_requests_own_total(): void
    {
        $investment = $this->place($this->investor, 9000);

        $this->actingAs($this->investor)->put(route('investments.update', $investment->id), ['amounts' => $this->amounts(10000)])
            ->assertSessionHasNoErrors();
        $this->assertSame(1000000, $investment->refresh()->total_cents);

        $this->actingAs($this->investor)->put(route('investments.update', $investment->id), ['amounts' => $this->amounts(10001)])
            ->assertSessionHasErrors('amounts');
        $this->assertSame(1000000, $investment->refresh()->total_cents);
    }

    public function test_investors_cannot_see_or_change_each_others_requests(): void
    {
        $investment = $this->place($this->investor, 500);
        $other = $this->makeUser('other@test.test', User::INVESTOR, 10000);

        $this->actingAs($other)->get(route('investments.show', $investment->id))->assertNotFound();
        $this->actingAs($other)->get(route('investments.edit', $investment->id))->assertNotFound();
        $this->actingAs($other)->put(route('investments.update', $investment->id), ['amounts' => $this->amounts(1)])->assertNotFound();
        $this->actingAs($other)->post(route('investments.cancel', $investment->id))->assertNotFound();
        $this->assertSame('pending', $investment->refresh()->status);
    }

    public function test_approving_locks_the_request_and_investor_sees_it_confirmed(): void
    {
        $investment = $this->place($this->investor, 500);
        $this->actingAs($this->admin)->post(route('admin.requests.review', $investment), ['decision' => 'approve'])
            ->assertSessionHasNoErrors();

        $this->actingAs($this->investor)->withCookie('locale', 'en')->get(route('investments.show', $investment->id))
            ->assertSee('Approved')->assertDontSee('Cancel request');
        $this->actingAs($this->investor)->put(route('investments.update', $investment->id), ['amounts' => $this->amounts(1)])
            ->assertSessionHasErrors('amounts');
        $this->actingAs($this->investor)->post(route('investments.cancel', $investment->id))->assertSessionHasErrors('amounts');
        $this->actingAs($this->admin)->post(route('admin.requests.review', $investment), ['decision' => 'decline'])
            ->assertSessionHasErrors('amounts');
        $this->assertSame('approved', $investment->refresh()->status);
        $this->assertDatabaseHas('audit_logs', ['action' => 'request_approved']);
    }

    public function test_adding_capital_twice_raises_free_amount_and_new_money_can_be_placed(): void
    {
        $this->place($this->investor, 10000);
        $this->assertSame(0, $this->free());

        foreach ([2500, 1500] as $amount) {
            $this->actingAs($this->admin)->post(route('admin.investors.capital', $this->investor), ['amount' => $amount, 'note' => "Plus {$amount}"])
                ->assertSessionHasNoErrors();
        }
        $this->assertSame(400000, $this->free());
        $this->assertSame(3, $this->investor->capitalGrants()->count());
        $this->assertSame((int) $this->investor->capitalGrants()->sum('amount_cents'), $this->investor->refresh()->capital_cents);

        foreach (['overview', 'profile'] as $page) {
            $this->actingAs($this->investor)->get(route($page))->assertSee('Plus 2500')->assertSee('Plus 1500');
        }
        $this->place($this->investor, 4000);
        $this->assertSame(0, $this->free());
    }

    public function test_capital_additions_must_be_positive_whole_euros(): void
    {
        foreach ([0, -100, 10.5, 'abc', ''] as $amount) {
            $this->actingAs($this->admin)->post(route('admin.investors.capital', $this->investor), ['amount' => $amount])
                ->assertSessionHasErrors('amount');
        }
        $this->assertSame(1000000, $this->investor->refresh()->capital_cents);
    }
}
