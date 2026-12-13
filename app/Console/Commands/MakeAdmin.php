<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\InvitationService;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

/** The first real admin, without the demo data. */
class MakeAdmin extends Command
{
    protected $signature = 'rem:admin {email} {name}';

    protected $description = 'Create an administrator and e-mail the invitation link';

    public function handle(InvitationService $invitations): int
    {
        $email = Str::lower($this->argument('email'));

        if (User::where('email', $email)->exists()) {
            $this->error('An account with this e-mail already exists.');

            return self::FAILURE;
        }

        $user = new User(['name' => $this->argument('name'), 'email' => $email, 'password' => Str::random(48)]);
        $user->role = User::ADMIN;
        $user->save();

        $result = $invitations->send($user);
        $this->info('Invitation link: '.$result['link']);

        return self::SUCCESS;
    }
}
