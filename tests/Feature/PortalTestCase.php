<?php

namespace Tests\Feature;

use App\Models\Investment;
use App\Models\Project;
use App\Models\User;
use App\Services\CapitalService;
use Database\Seeders\CatalogSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

abstract class PortalTestCase extends TestCase
{
    use RefreshDatabase;

    protected const PASSWORD = 'secret-password';

    protected User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CatalogSeeder::class);
        $this->admin = $this->makeUser('admin@test.test', User::ADMIN);
    }

    protected function makeUser(string $email, string $role = User::INVESTOR, int $euros = 0): User
    {
        $user = new User(['name' => 'Test '.$email, 'email' => $email, 'password' => self::PASSWORD]);
        $user->forceFill(['role' => $role, 'joined_at' => now(), 'invited_at' => now()])->save();

        if ($euros > 0) {
            app(CapitalService::class)->grant($user, $euros * 100, $this->admin);
        }

        return $user->refresh();
    }

    /** @return array<int,int> project id => euros */
    protected function amounts(int ...$euros): array
    {
        $ids = Project::active()->orderBy('id')->pluck('id');

        return collect($euros)->mapWithKeys(fn ($amount, $i) => [$ids[$i] => $amount])->all();
    }

    protected function place(User $user, int ...$euros): Investment
    {
        $this->actingAs($user)->post(route('invest.store'), ['amounts' => $this->amounts(...$euros)])
            ->assertSessionHasNoErrors()->assertRedirect();

        return Investment::latest('id')->firstOrFail();
    }
}
