<?php

namespace App\View\Components;

use App\Models\Investment;
use Illuminate\View\Component;

class Layout extends Component
{
    public function __construct(public string $title, public string $page = '') {}

    public function render()
    {
        $user = auth()->user();

        return view('layouts.app', [
            'user' => $user,
            'nav' => $this->navigation($user),
        ]);
    }

    /** @return list<array{route:string, match:string|array, label:string, icon:string, count?:int}> */
    private function navigation($user): array
    {
        if (! $user) {
            return [];
        }

        if ($user->isAdmin()) {
            return [
                ['route' => 'admin.investors', 'match' => 'admin.investors', 'label' => 'app.nav.investors', 'icon' => ''],
                ['route' => 'admin.requests', 'match' => 'admin.requests', 'label' => 'app.nav.requests', 'icon' => '', 'count' => Investment::where('status', Investment::PENDING)->count()],
                ['route' => 'admin.properties', 'match' => 'admin.properties', 'label' => 'app.nav.properties', 'icon' => ''],
                ['route' => 'admin.properties.create', 'match' => 'admin.properties.create', 'label' => 'app.nav.add_property', 'icon' => ''],
            ];
        }

        return [
            ['route' => 'overview', 'match' => 'overview', 'label' => 'app.nav.home', 'icon' => 'home'],
            ['route' => 'invest', 'match' => ['invest', 'investments.*'], 'label' => 'app.nav.invest', 'icon' => 'invest'],
            ['route' => 'projects.index', 'match' => 'projects.*', 'label' => 'app.nav.projects', 'icon' => 'projects'],
            ['route' => 'analytics', 'match' => 'analytics', 'label' => 'app.nav.analytics', 'icon' => 'analytics'],
            ['route' => 'profile', 'match' => 'profile', 'label' => 'app.nav.profile', 'icon' => 'profile'],
        ];
    }
}
