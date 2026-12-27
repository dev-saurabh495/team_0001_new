<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class DashboardController extends Controller
{
    /**
     * Admin Dashboard
     */
    public function index(): View
    {
        $user = auth()->user();

        $stats = [
            'members'  => User::count(),
            'events'   => 0,
            'news'     => 0,
            'messages' => 0,
        ];

        $notifications = $user->notifications()
            ->latest()
            ->take(10)
            ->get();

        $unreadNotifications = $user->unreadNotifications()->count();

        return view('admin.dashboard', compact(
            'stats',
            'notifications',
            'unreadNotifications'
        ));
    }

    /**
     * Notifications Page
     */
    public function notifications(): View
    {
        $user = auth()->user();

        $notifications = $user->notifications()
            ->latest()
            ->paginate(10);

        $totalNotifications = $user->notifications()->count();

        $unreadNotifications = $user->unreadNotifications()->count();

        return view('admin.notifications.index', compact(
            'notifications',
            'totalNotifications',
            'unreadNotifications'
        ));
    }

    /**
     * Yajra DataTable AJAX Data
     */
    public function notificationsData(Request $request)
    {
        $query = auth()->user()
            ->notifications()
            ->getQuery();

        return DataTables::eloquent($query)

            ->addColumn('type_badge', function ($notification) {
                $type = $notification->data['type'] ?? 'activity';

                $config = [
                    'login' => [
                        'label' => 'Login',
                        'color' => 'success',
                        'icon'  => 'sign-in-alt',
                    ],
                    'logout' => [
                        'label' => 'Logout',
                        'color' => 'warning',
                        'icon'  => 'sign-out-alt',
                    ],
                ];

                $item = $config[$type] ?? [
                    'label' => ucfirst($type),
                    'color' => 'info',
                    'icon'  => 'bell',
                ];

                return '<span class="badge badge-' . $item['color'] . '">
                    <i class="fas fa-' . $item['icon'] . ' mr-1"></i>
                    ' . e($item['label']) . '
                </span>';
            })

            ->addColumn('title', function ($notification) {
                return $notification->data['title'] ?? 'New Notification';
            })

            ->addColumn('message', function ($notification) {
                return $notification->data['message'] ?? 'No message available.';
            })

            ->addColumn('status', function ($notification) {
                if ($notification->read_at) {
                    return '<span class="badge badge-success">Read</span>';
                }

                return '<span class="badge badge-danger">Unread</span>';
            })

            ->editColumn('created_at', function ($notification) {
                return $notification->created_at
                    ? $notification->created_at->format('d M Y, h:i A')
                    : '-';
            })

            ->addColumn('action', function ($notification) {
                if ($notification->read_at) {
                    return '<span class="text-muted">Completed</span>';
                }

                $url = route(
                    'admin.notifications.read',
                    $notification->id
                );

                return '
                    <form action="' . $url . '" method="POST">
                        ' . csrf_field() . '
                        <button type="submit"
                            class="btn btn-sm btn-outline-primary"
                            title="Mark as read">
                            <i class="fas fa-check"></i>
                        </button>
                    </form>
                ';
            })

            ->filterColumn('title', function ($query, $keyword) {
                $query->where('data->title', 'like', "%{$keyword}%");
            })

            ->filterColumn('message', function ($query, $keyword) {
                $query->where('data->message', 'like', "%{$keyword}%");
            })

            ->orderColumn('created_at', 'created_at $1')

            ->rawColumns([
                'type_badge',
                'status',
                'action',
            ])

            ->make(true);
    }

    /**
     * Mark Single Notification as Read
     */
    public function markNotificationAsRead(string $id): RedirectResponse
    {
        $notification = auth()->user()
            ->notifications()
            ->findOrFail($id);

        $notification->markAsRead();

        return back()->with('success', 'Notification marked as read.');
    }

    /**
     * Mark All Notifications as Read
     */
    public function markAllNotificationsAsRead(): RedirectResponse
    {
        auth()->user()
            ->unreadNotifications()
            ->update([
                'read_at' => now(),
            ]);

        return back()->with('success', 'All notifications marked as read.');
    }
}
