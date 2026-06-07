<?php

namespace App\Http\Controllers;

use App\Models\RestaurantTable;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index()
    {
        $tables = RestaurantTable::orderBy('number')->get();
        return view('tables.index', compact('tables'));
    }

    public function seat(Request $request, RestaurantTable $table)
    {
        $request->validate([
            'customer_name' => 'required|string|max:100',
        ]);

        try {
            $table->getStateObject()->seat($table, $request->customer_name);
            return redirect()->route('orders.create', $table)
                ->with('success', "Table {$table->number} seated for {$request->customer_name}.");
        } catch (\LogicException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function reserve(Request $request, RestaurantTable $table)
    {
        $request->validate(['customer_name' => 'required|string|max:100']);

        $table->update(['state' => 'reserved', 'customer_name' => $request->customer_name]);
        return back()->with('success', "Table {$table->number} reserved for {$request->customer_name}.");
    }

    public function clear(RestaurantTable $table)
    {
        try {
            $table->getStateObject()->clear($table);
            return back()->with('success', "Table {$table->number} cleared and now free.");
        } catch (\LogicException $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function requestBill(RestaurantTable $table)
    {
        try {
            $table->getStateObject()->requestBill($table);
            $order = $table->activeOrder();
            if ($order) {
                return redirect()->route('billing.show', $order)
                    ->with('success', "Bill requested for Table {$table->number}.");
            }
            return back()->with('success', "Table {$table->number} is now awaiting bill.");
        } catch (\LogicException $e) {
            return back()->with('error', $e->getMessage());
        }
    }
}
