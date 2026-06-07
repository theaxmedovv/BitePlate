<?php

namespace App\Http\Controllers;

use App\Models\OrderHistoryLog;
use App\Patterns\Singleton\OrderHistoryLog as HistorySingleton;
use App\Patterns\Iterator\OrderHistoryIterator;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        $log           = HistorySingleton::getInstance();
        $allRecords    = $log->all();
        $iterator      = new OrderHistoryIterator($allRecords);
        $topDishes     = $iterator->topDishes(10);
        $totalRevenue  = $log->getTotalRevenue();
        $mostOrdered   = $log->getMostOrderedItem();
        $recentOrders  = OrderHistoryLog::latest()->take(20)->get();

        return view('reports.index', compact(
            'totalRevenue', 'mostOrdered', 'topDishes', 'recentOrders'
        ));
    }

    public function history(Request $request)
    {
        $log = HistorySingleton::getInstance();

        if ($request->filled('from') && $request->filled('to')) {
            $records = $log->getByDateRange($request->from, $request->to);
        } elseif ($request->filled('table')) {
            $records = $log->getByTable((int)$request->table);
        } else {
            $records = $log->all();
        }

        return view('reports.history', compact('records'));
    }
}
