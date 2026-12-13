<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;

class PropertyController extends Controller
{
    public function index()
    {
        return view('admin.properties', ['projects' => Project::orderBy('status')->orderBy('id')->get()]);
    }

    public function create()
    {
        return view('admin.property-create');
    }
}
