<?php

namespace App\Http\Controllers;

use App\Models\RestaurantTable;
use App\Models\BpNotification;
use App\Models\Order;

class DashboardController extends Controller
{
    public function index()
    {
        $tables        = RestaurantTable::orderBy('number')->get();
        $notifications = BpNotification::where('is_read', false)->latest()->take(10)->get();
        $activeOrders  = Order::whereNotIn('status', ['billed', 'cancelled'])->count();

        return view('dashboard', compact('tables', 'notifications', 'activeOrders'));
    }

    public function markRead(BpNotification $notification)
    {
        $notification->update(['is_read' => true]);
        return back();
    }

    public function markAllRead()
    {
        BpNotification::where('is_read', false)->update(['is_read' => true]);
        return back()->with('success', 'All notifications marked as read.');
    }
}
