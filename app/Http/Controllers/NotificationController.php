<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        $today = $user->notifications()->whereDate('created_at', today())->latest()->get();

        $countByCategory = fn (string $category): int => $today
            ->filter(fn ($notification) => ($notification->data['category'] ?? null) === $category)
            ->count();

        $counts = [
            'all' => $today->count(),
            'unread' => $today->whereNull('read_at')->count(),
            'booking' => $countByCategory('booking'),
            'item_request' => $countByCategory('item_request'),
            'supply_request' => $countByCategory('supply_request'),
            'complaint' => $countByCategory('complaint'),
        ];

        return view('notifications.index', [
            'notifications' => $today,
            'counts' => $counts,
        ]);
    }

    public function markRead(Request $request, string $notification)
    {
        $item = $request->user()->notifications()->where('id', $notification)->firstOrFail();
        if (is_null($item->read_at)) {
            $item->markAsRead();
        }

        $url = $item->data['url'] ?? route('data-notification');

        if ($request->expectsJson()) {
            return response()->json(['ok' => true, 'url' => $url]);
        }

        return redirect($url);
    }

    public function markAllRead(Request $request)
    {
        $request->user()->unreadNotifications->markAsRead();

        if ($request->expectsJson()) {
            return response()->json(['ok' => true]);
        }

        return back();
    }
}
