<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): View
    {
        $search = $request->input('search');

        $notifications = $request->user()
            ->notifications()
            ->when($search, fn ($query, $value) => $query->where('data->message', 'like', "%{$value}%"))
            ->orderByDesc('created_at')
            ->paginate(20)
            ->withQueryString();

        return view('notifications.index', compact('notifications', 'search'));
    }

    public function marquerLue(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return back()->with('status', __('messages.notification.marquee_lue'));
    }

    public function toutMarquerLues(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('status', __('messages.notification.toutes_lues'));
    }
}
