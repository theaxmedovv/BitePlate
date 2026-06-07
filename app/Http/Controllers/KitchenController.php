<?php

namespace App\Http\Controllers;

use App\Models\KitchenCommand;
use App\Models\Order;
use App\Patterns\Command\KitchenQueue;
use Illuminate\Http\Request;

class KitchenController extends Controller
{
    public function __construct(private readonly KitchenQueue $queue) {}

    public function index()
    {
        $pending  = KitchenCommand::with('order.table', 'order.orderItems.menuItem')
            ->whereIn('status', ['pending', 'executed'])
            ->whereHas('order', fn($q) => $q->whereNotIn('status', ['billed', 'cancelled']))
            ->orderBy('priority')
            ->orderBy('created_at')
            ->get();

        $history  = KitchenCommand::with('order.table')
            ->latest()
            ->take(20)
            ->get();

        return view('kitchen.index', compact('pending', 'history'));
    }

    public function execute(Request $request)
    {
        $request->validate([
            'order_id'     => 'required|exists:orders,id',
            'command_type' => 'required|in:prepare,cancel,expedite',
        ]);

        $order   = Order::with('table')->findOrFail($request->order_id);
        $command = $this->queue->dispatch($request->command_type, $order);

        return back()->with('success', "Executed: {$command->getDescription()}");
    }

    public function undo(Request $request)
    {
        $request->validate(['order_id' => 'required|exists:orders,id']);

        $order   = Order::with('table')->findOrFail($request->order_id);
        $command = $this->queue->undoLast($order);

        if (!$command) {
            return back()->with('error', 'No command to undo for this order.');
        }

        return back()->with('success', "Undone: {$command->getDescription()}");
    }
}
