<?php

namespace Database\Seeders;

use App\Models\Investment;
use App\Models\Project;
use App\Models\User;
use App\Services\CapitalService;
use App\Services\InvestmentService;
use App\Services\InvitationService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

/**
 * Invented accounts with a published password. Never seeded in production;
 * use `php artisan rem:admin` there.
 */
class DemoAccountsSeeder extends Seeder
{
    public const PASSWORD = 'Demo-REM-2026';

    public const INVITED = 'ivana@reminvest.test';

    public function run(InvitationService $invitations, CapitalService $capital, InvestmentService $investments): void
    {
        if (app()->environment('production')) {
            $this->command?->warn('Production: demo accounts skipped. Run: php artisan rem:admin you@example.com "Your Name"');

            return;
        }

        if (! User::where('email', 'admin@reminvest.test')->exists()) {
            $admin = $this->user('REM Admin', 'admin@reminvest.test', 80, User::ADMIN);

            // Joined, two later additions, one approved and one pending request.
            $elena = $this->user('Elena Risteska', 'elena@reminvest.test', 75);
            $this->grant($capital, $elena, $admin, 100000, 75, null);
            $first = $this->request($investments, $elena, 'Пролетен план', ['debar-maalo-residence' => 35000, 'kozle-house' => 30000, 'ohrid-lakeside-stay' => 15000], 62);
            $investments->review($first, $admin, true, 'Потврдено со вас по телефон.');
            $first->update(['reviewed_at' => now()->subDays(60)]);
            $this->grant($capital, $elena, $admin, 50000, 34, 'По пролетниот преглед');
            $this->grant($capital, $elena, $admin, 30000, 9, 'Дополнителен договор');
            $this->request($investments, $elena, 'Есенски додаток', ['vodno-villas' => 25000, 'taftalidze-skyline' => 10000], 2);

            // Joined, one declined request, everything still free.
            $bojan = $this->user('Bojan Trajkovski', 'bojan@reminvest.test', 40);
            $this->grant($capital, $bojan, $admin, 60000, 40, null);
            $declined = $this->request($investments, $bojan, null, ['aerodrom-developer-shares' => 20000], 20);
            $investments->review($declined, $admin, false, 'Прво да поразговараме за ризикот.');

            // Joined, then disabled.
            $stefan = $this->user('Stefan Ilievski', 'stefan@reminvest.test', 30);
            $this->grant($capital, $stefan, $admin, 25000, 30, null);
            $stefan->forceFill(['is_active' => false])->save();

            // Invited, has not joined.
            $ivana = $this->user('Ivana Kostovska', self::INVITED, 1, User::INVESTOR, false);
            $this->grant($capital, $ivana, $admin, 40000, 1, null);
        }

        $this->report($invitations);
    }

    private function user(string $name, string $email, int $daysAgo, string $role = User::INVESTOR, bool $joined = true): User
    {
        $user = new User(['name' => $name, 'email' => $email, 'password' => $joined ? self::PASSWORD : Str::random(48)]);
        $user->forceFill([
            'role' => $role,
            'invited_at' => now()->subDays($daysAgo),
            'joined_at' => $joined ? now()->subDays($daysAgo) : null,
        ])->save();

        return $user;
    }

    private function grant(CapitalService $capital, User $user, User $admin, int $euros, int $daysAgo, ?string $note): void
    {
        $capital->grant($user, $euros * 100, $admin, $note)->forceFill(['created_at' => Carbon::now()->subDays($daysAgo)])->save();
    }

    private function request(InvestmentService $investments, User $user, ?string $title, array $bySlug, int $daysAgo): Investment
    {
        $ids = Project::pluck('id', 'slug');
        $amounts = [];
        foreach ($bySlug as $slug => $euros) {
            $amounts[$ids[$slug]] = $euros;
        }
        $investment = $investments->save($user, $amounts, $title);
        $investment->update(['submitted_at' => now()->subDays($daysAgo)]);

        return $investment;
    }

    private function report(InvitationService $invitations): void
    {
        $lines = [
            '',
            '  DEMO ACCOUNTS (password for all joined accounts: '.self::PASSWORD.')',
            '    admin@reminvest.test   administrator',
            '    elena@reminvest.test   investor: approved + pending request, two capital additions',
            '    bojan@reminvest.test   investor: nothing placed yet, one declined request',
            '    stefan@reminvest.test  disabled account (login is refused)',
        ];

        $ivana = User::where('email', self::INVITED)->first();
        if ($ivana && ! $ivana->joined_at) {
            $lines[] = '    '.self::INVITED.'   invited, not joined. Invitation link (works once):';
            $lines[] = '    '.route('invitation.show', $invitations->issue($ivana));
        }

        foreach ($lines as $line) {
            $this->command?->line($line);
        }
    }
}
