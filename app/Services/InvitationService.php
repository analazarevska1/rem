<?php

namespace App\Services;

use App\Mail\InvitationMail;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Throwable;

class InvitationService
{
    public function __construct(private CapitalService $capital, private AuditService $audit) {}

    /**
     * @return array{user: User, link: string, sent: bool}
     */
    public function create(User $admin, string $name, string $email, string $role, int $capitalCents): array
    {
        $user = DB::transaction(function () use ($admin, $name, $email, $role, $capitalCents) {
            $user = new User(['name' => $name, 'email' => Str::lower($email), 'password' => Str::random(48)]);
            $user->role = $role;
            $user->save();
            $this->audit->log($admin, 'account_created', "{$user->email} ({$role})");

            if ($role === User::INVESTOR) {
                $this->capital->grant($user, $capitalCents, $admin);
            }

            return $user;
        });

        return ['user' => $user] + $this->send($user);
    }

    /** Issues a fresh single-use link (the previous one stops working) and e-mails it. */
    public function send(User $user): array
    {
        $token = $this->issue($user);
        $link = $this->link($token);

        // A mail server problem must not lose the account: the admin still gets the link.
        try {
            Mail::to($user->email)->send(new InvitationMail($user, $link));
            $sent = true;
        } catch (Throwable $e) {
            Log::error('Invitation mail failed: '.$e->getMessage());
            $sent = false;
        }

        return ['link' => $link, 'sent' => $sent];
    }

    public function issue(User $user): string
    {
        $token = Str::random(48);
        $user->forceFill(['invitation_token' => $this->hash($token), 'invited_at' => now()])->save();

        return $token;
    }

    /** 404 for an unknown link, 410 for one that was used or belongs to a disabled account. */
    public function resolve(string $token): User
    {
        $user = User::where('invitation_token', $this->hash($token))->firstOrFail();
        abort_if($user->joined_at !== null || ! $user->is_active, 410);

        return $user;
    }

    public function accept(string $token, string $password): User
    {
        return DB::transaction(function () use ($token, $password) {
            $user = $this->resolve($token);
            $user->forceFill(['password' => $password, 'joined_at' => now()])->save();

            return $user;
        });
    }

    /** Uses APP_URL when it is set to a real address, so the e-mail never points at localhost. */
    public function link(string $token): string
    {
        $base = (string) config('app.url');

        if (in_array(parse_url($base, PHP_URL_HOST), ['localhost', '127.0.0.1', null], true)) {
            return route('invitation.show', $token);
        }

        return rtrim($base, '/').route('invitation.show', $token, false);
    }

    private function hash(string $token): string
    {
        return hash('sha256', $token);
    }
}
