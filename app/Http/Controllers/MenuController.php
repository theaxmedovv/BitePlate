<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;
use App\Patterns\Factory\StarterFactory;
use App\Patterns\Factory\MainCourseFactory;
use App\Patterns\Factory\DessertFactory;
use App\Patterns\Factory\BeverageFactory;
use App\Patterns\Factory\ComboFactory;
use App\Patterns\Composite\ComboMealComposite;
use App\Patterns\Composite\DishLeaf;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        $items = MenuItem::where('is_available', true)->orderBy('type')->orderBy('name')->get();

        // Composite pattern demo: build a sample combo for display
        $combo = new ComboMealComposite('Lunch Deal', null, 0.15);
        $combo->add(new DishLeaf('Tomato Soup', 5.50));
        $combo->add(new DishLeaf('Grilled Chicken', 12.00));
        $combo->add(new DishLeaf('House Lemonade', 3.50));
        $comboDisplay = $combo->display();
        $comboPrice   = $combo->getPrice();

        return view('menu.index', compact('items', 'comboDisplay', 'comboPrice'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:120',
            'type'        => 'required|in:starter,main,dessert,beverage,combo',
            'base_price'  => 'required|numeric|min:0',
            'description' => 'nullable|string|max:500',
            'allergens'   => 'nullable|string',
        ]);

        // Factory Method pattern — delegate creation to the correct factory
        $factory = match ($request->type) {
            'starter'  => new StarterFactory(),
            'main'     => new MainCourseFactory(),
            'dessert'  => new DessertFactory(),
            'beverage' => new BeverageFactory(),
            'combo'    => new ComboFactory(),
        };

        $allergens = $request->allergens
            ? array_map('trim', explode(',', $request->allergens))
            : [];

        $factory->create(
            $request->name,
            (float)$request->base_price,
            $request->description ?? '',
            $allergens
        );

        return redirect()->route('menu.index')->with('success', "Menu item '{$request->name}' added.");
    }

    public function toggle(MenuItem $menuItem)
    {
        $menuItem->update(['is_available' => !$menuItem->is_available]);
        return back()->with('success', "'{$menuItem->name}' availability updated.");
    }
}
