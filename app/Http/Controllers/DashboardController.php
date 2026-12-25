<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use App\Models\User;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        // Notifications
        $notifications = $user->notifications()
            ->latest()
            ->limit(8)
            ->get();

        $unreadNotifications = $user->unreadNotifications()->count();

        // Dashboard Statistics
        $stats = [
            'members' => User::count(),
            // Update these when Event and News modules are created
            'events' => 0,
            'news' => 0,
        ];

        // Additional Member Information
        $accountDays = $user->created_at
            ? (int) $user->created_at->diffInDays(now())
            : 0;

        return view('dashboard', compact(
            'user',
            'stats',
            'notifications',
            'unreadNotifications',
            'accountDays'
        ));
    }
}
