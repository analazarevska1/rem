<?php

namespace Tests\Feature;

use App\Mail\InvitationMail;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

class AccessTest extends PortalTestCase
{
    public function test_guests_cannot_register_or_reach_the_portal(): void
    {
        $this->assertFalse(Route::has('register'));
        $this->get('/register')->assertNotFound();
        $this->post('/register', ['email' => 'x@x.test'])->assertNotFound();

        foreach (['/overview', '/invest', '/investments', '/projects', '/analytics', '/profile', '/password', '/admin/investors', '/admin/requests'] as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
        $this->get('/')->assertOk();
    }

    public function test_admin_creates_account_mail_is_sent_and_link_works_once(): void
    {
        Mail::fake();

        $this->actingAs($this->admin)->post(route('admin.investors.store'), [
            'name' => 'New Person', 'email' => 'New@Test.test', 'role' => 'investor', 'capital' => 75000,
        ])->assertSessionHasNoErrors()->assertRedirect(route('admin.investors'));

        $user = User::where('email', 'new@test.test')->firstOrFail();
        $this->assertSame(7500000, $user->capital_cents);
        $this->assertSame('invited', $user->state());

        $link = null;
        Mail::assertSent(InvitationMail::class, function (InvitationMail $mail) use (&$link) {
            $link = $mail->link;

            return $mail->hasTo('new@test.test');
        });
        $this->assertStringNotContainsString($user->invitation_token, $link, 'only a hash is stored');

        $this->post(route('logout'));
        $this->get($link)->assertOk()->assertSee('new@test.test')->assertDontSee('75.000');
        $this->post($link, ['password' => 'a-new-password', 'password_confirmation' => 'a-new-password'])
            ->assertRedirect(route('login'));
        $this->assertGuest();

        $this->get($link)->assertStatus(410);
        $this->post($link, ['password' => 'another-one-123', 'password_confirmation' => 'another-one-123'])->assertStatus(410);
        $this->post('/login', ['email' => 'new@test.test', 'password' => 'a-new-password'])->assertRedirect(route('overview'));
        $this->assertAuthenticated();
    }

    public function test_invitation_link_uses_app_url_when_it_is_a_real_address(): void
    {
        Mail::fake();
        config(['app.url' => 'http://192.168.1.25:8000']);
        $this->actingAs($this->admin)->post(route('admin.investors.store'), ['name' => 'B', 'email' => 'b@test.test', 'role' => 'investor', 'capital' => 10]);

        $this->assertStringStartsWith('http://192.168.1.25:8000/invitation/', session('invitation')['link']);
    }

    public function test_resending_invalidates_the_previous_link_and_is_refused_after_joining(): void
    {
        Mail::fake();
        $this->actingAs($this->admin)->post(route('admin.investors.store'), ['name' => 'A', 'email' => 'a@test.test', 'role' => 'investor', 'capital' => 10]);
        $first = session('invitation')['link'];
        $user = User::where('email', 'a@test.test')->firstOrFail();

        $this->post(route('admin.investors.resend', $user))->assertRedirect();
        $second = session('invitation')['link'];
        $this->get($first)->assertNotFound();
        $this->get($second)->assertOk();

        $joined = $this->makeUser('joined@test.test');
        $this->actingAs($this->admin)->post(route('admin.investors.resend', $joined))->assertNotFound();
    }

    public function test_a_disabled_user_cannot_log_in_and_loses_sessions(): void
    {
        $user = $this->makeUser('off@test.test');
        DB::table('sessions')->insert(['id' => 'abc', 'user_id' => $user->id, 'payload' => '', 'last_activity' => time()]);

        $this->actingAs($this->admin)->post(route('admin.investors.toggle', $user))->assertRedirect();
        $this->assertSame(0, DB::table('sessions')->where('user_id', $user->id)->count());

        $this->post(route('logout'));
        $this->post('/login', ['email' => 'off@test.test', 'password' => self::PASSWORD])->assertSessionHasErrors('email');
        $this->assertGuest();

        // and an already authenticated request is thrown out
        $this->actingAs($user->refresh())->get('/overview')->assertRedirect(route('login'));
    }

    public function test_login_is_rate_limited(): void
    {
        $this->makeUser('r@test.test');
        foreach (range(1, 5) as $i) {
            $this->post('/login', ['email' => 'r@test.test', 'password' => 'wrong']);
        }
        $this->post('/login', ['email' => 'r@test.test', 'password' => self::PASSWORD])->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_investor_gets_403_on_every_admin_route(): void
    {
        $investor = $this->makeUser('i@test.test', User::INVESTOR, 1000);
        $investment = $this->place($investor, 100);
        $checked = 0;

        foreach (Route::getRoutes() as $route) {
            if (! str_starts_with($route->uri(), 'admin')) {
                continue;
            }
            $uri = '/'.str_replace(['{user}', '{investment}'], [(string) $investor->id, (string) $investment->id], $route->uri());
            $this->actingAs($investor)->call($route->methods()[0], $uri)->assertForbidden();
            $checked++;
        }
        $this->assertGreaterThanOrEqual(9, $checked);
    }

    public function test_role_status_and_capital_are_not_mass_assignable(): void
    {
        $user = $this->makeUser('m@test.test');
        $user->fill(['role' => 'admin', 'is_active' => false, 'capital_cents' => 999999]);

        $this->assertSame('investor', $user->role);
        $this->assertTrue($user->is_active);
        $this->assertSame(0, $user->capital_cents);
    }
}
