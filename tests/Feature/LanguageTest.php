<?php

namespace Tests\Feature;

use App\Models\Investment;
use App\Models\Project;
use App\Models\User;
use App\Services\InvitationService;
use App\Support\TranslationCheck;
use Illuminate\Support\Facades\Lang;

class LanguageTest extends PortalTestCase
{
    public function test_both_languages_have_the_same_keys(): void
    {
        $this->assertSame([], app(TranslationCheck::class)->problems());
    }

    public function test_every_page_renders_in_both_languages_without_missing_keys(): void
    {
        $missing = [];
        Lang::handleMissingKeysUsing(function (string $key) use (&$missing) {
            if (str_starts_with($key, 'app.')) {
                $missing[] = $key;
            }

            return $key;
        });

        $investor = $this->makeUser('p@test.test', User::INVESTOR, 50000);
        $empty = $this->makeUser('e@test.test', User::INVESTOR, 100);
        $approved = $this->place($investor, 1000, 2000);
        $this->actingAs($this->admin)->post(route('admin.requests.review', $approved), ['decision' => 'approve', 'note' => 'ok']);
        $pending = $this->place($investor, 500);
        $cancelled = $this->place($investor, 100);
        $this->actingAs($investor)->post(route('investments.cancel', $cancelled->id));
        $declined = $this->place($investor, 100);
        $this->actingAs($this->admin)->post(route('admin.requests.review', $declined), ['decision' => 'decline']);

        $invited = new User(['name' => 'Guest', 'email' => 'g@test.test', 'password' => 'xxxxxxxxxx']);
        $invited->save();
        $token = app(InvitationService::class)->issue($invited);

        $investorPages = ['/overview', '/invest', '/invest?project=kozle-house', '/investments', "/investments/{$approved->id}",
            "/investments/{$pending->id}", "/investments/{$pending->id}/edit", '/projects', '/projects?status=completed',
            '/analytics', '/profile', '/password'];
        foreach (Project::pluck('slug') as $slug) {
            $investorPages[] = "/projects/{$slug}";
        }
        $adminPages = ['/admin/investors', '/admin/requests', '/admin/properties', '/admin/properties/create'];

        foreach (['mk' => 'Почетна', 'en' => 'Home'] as $locale => $word) {
            $this->withCookie('locale', $locale);
            auth()->logout();
            $this->get('/login')->assertOk()->assertSee("lang=\"{$locale}\"", false);
            $this->get('/')->assertOk();
            $this->get("/invitation/{$token}")->assertOk();
            $this->get('/nowhere')->assertNotFound();

            foreach ($investorPages as $url) {
                $this->actingAs($investor)->get($url)->assertOk()->assertSee($word);
                $this->assertNoRawKeys($url);
            }
            foreach (['/overview', '/analytics', '/investments', '/invest'] as $url) {
                $this->actingAs($empty)->get($url)->assertOk();
            }
            foreach ($adminPages as $url) {
                $this->actingAs($this->admin)->get($url)->assertOk();
                $this->assertNoRawKeys($url);
            }
            $this->actingAs($investor)->get('/admin/requests')->assertForbidden();
        }

        $this->assertSame([], array_values(array_unique($missing)));
        $this->assertSame(4, Investment::count());
    }

    /** An untranslated key would show up as "app.something" (app.js is a file, not a key). */
    private function assertNoRawKeys(string $url): void
    {
        $html = $this->get($url)->getContent();
        $this->assertDoesNotMatchRegularExpression('/\bapp\.(?!js\b)[a-z]/', $html, $url);
    }

    public function test_language_switch_sets_a_cookie(): void
    {
        $this->get('/lang/en')->assertRedirect()->assertCookie('locale', 'en');
        $this->get('/lang/de')->assertNotFound();
    }
}
