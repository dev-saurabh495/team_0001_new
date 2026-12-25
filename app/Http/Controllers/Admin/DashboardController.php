<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'members'  => User::count(),
            'events'   => 0,
            'news'     => 0,
            'messages' => 0,
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
