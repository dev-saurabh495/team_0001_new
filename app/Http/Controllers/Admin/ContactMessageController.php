<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class ContactMessageController extends Controller
{
    public function index()
    {
        $statusCounts = ContactMessage::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.contact-messages.index', compact('statusCounts'));
    }

    public function data(Request $request)
    {
        $query = ContactMessage::query()
            ->select([
                'id',
                'name',
                'email',
                'phone',
                'subject',
                'message',
                'status',
                'created_at',
            ])
            ->latest('id');

        return DataTables::eloquent($query)
            ->addIndexColumn()

            ->editColumn('email', function ($row) {
                return '<a href="mailto:' . e($row->email) . '">'
                    . e($row->email) . '</a>';
            })

            ->editColumn('phone', function ($row) {
                return $row->phone
                    ? e($row->phone)
                    : '<span class="text-muted">N/A</span>';
            })

            ->editColumn('status', function ($row) {
                $badges = [
                    'new' => 'danger',
                    'read' => 'primary',
                    'replied' => 'success',
                    'archived' => 'secondary',
                ];

                $class = $badges[$row->status] ?? 'secondary';

                return '<span class="badge badge-' . $class . '">'
                    . e(ucfirst($row->status))
                    . '</span>';
            })

            ->editColumn('created_at', function ($row) {
                return $row->created_at
                    ? $row->created_at->format('d M Y, h:i A')
                    : 'N/A';
            })


            ->addColumn('action', function ($message) {

                $actions = [
                    'new' => [
                        'read' => 'Mark as Read',
                        'replied' => 'Mark as Replied',
                        'archived' => 'Archive',
                    ],
                    'read' => [
                        'new' => 'Mark as New',
                        'replied' => 'Mark as Replied',
                        'archived' => 'Archive',
                    ],
                    'replied' => [
                        'new' => 'Mark as New',
                        'read' => 'Mark as Read',
                        'archived' => 'Archive',
                    ],
                    'archived' => [
                        'new' => 'Restore as New',
                        'read' => 'Restore as Read',
                        'replied' => 'Restore as Replied',
                    ],
                ];

                $icons = [
                    'new' => 'fa-undo',
                    'read' => 'fa-envelope-open',
                    'replied' => 'fa-reply',
                    'archived' => 'fa-archive',
                ];

                $menu = '';

                foreach (($actions[$message->status] ?? []) as $status => $label) {

                    $menu .= '
            <button type="button"
                class="dropdown-item change-message-status"
                data-id="' . $message->id . '"
                data-status="' . $status . '">

                <i class="fas ' . $icons[$status] . ' mr-2"></i>
                ' . $label . '

            </button>
        ';
                }

                return '
        <div class="btn-group">

            <button type="button"
                class="btn btn-info btn-sm view-message"

                data-name="' . e($message->name) . '"
                data-email="' . e($message->email) . '"
                data-phone="' . e($message->phone ?? 'N/A') . '"
                data-subject="' . e($message->subject) . '"
                data-message="' . e($message->message) . '"
                data-status="' . e(ucfirst($message->status)) . '"
                data-date="' . e($message->created_at?->format('d M Y, h:i A')) . '">

                <i class="fas fa-eye mr-1"></i>
                View

            </button>

            <button type="button"
                class="btn btn-secondary btn-sm dropdown-toggle dropdown-toggle-split"
                data-toggle="dropdown"
                aria-haspopup="true"
                aria-expanded="false">

                <span class="sr-only">Toggle Actions</span>

            </button>

            <div class="dropdown-menu dropdown-menu-right">

                <h6 class="dropdown-header">
                    Message Actions
                </h6>

                ' . $menu . '

            </div>

        </div>
    ';
            })
            ->rawColumns(['email', 'phone', 'status', 'action'])


            ->rawColumns([
                'email',
                'phone',
                'status',
                'action',
            ])
            ->toJson();
    }


    public function updateStatus(Request $request, ContactMessage $message)
    {
        $validated = $request->validate([
            'status' => 'required|in:new,read,replied,archived',
        ]);

        $message->update([
            'status' => $validated['status'],
        ]);

        $counts = ContactMessage::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return response()->json([
            'success' => true,
            'message' => 'Message status updated successfully.',
            'status' => $message->status,
            'counts' => [
                'new' => $counts['new'] ?? 0,
                'read' => $counts['read'] ?? 0,
                'replied' => $counts['replied'] ?? 0,
                'archived' => $counts['archived'] ?? 0,
            ],
        ]);
    }
}
