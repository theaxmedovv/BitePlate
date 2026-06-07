@extends('layouts.app')
@section('title', 'Menu Management')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Menu list --}}
    <div class="lg:col-span-2 space-y-5">
        @foreach (['starter','main','dessert','beverage','combo'] as $type)
        @php $typeItems = $items->where('type', $type); @endphp
        @if ($typeItems->isNotEmpty())
        <div class="card">
            <h2 class="font-semibold text-gray-900 mb-4 flex items-center gap-2 capitalize">
                <span class="text-lg">
                    @switch($type)
                        @case('starter') 🥗 @break
                        @case('main') 🍽️ @break
                        @case('dessert') 🍰 @break
                        @case('beverage') 🥤 @break
                        @case('combo') 🎁 @break
                    @endswitch
                </span>
                {{ ucfirst($type) }}s
                <span class="ml-auto text-xs text-gray-400 font-normal">{{ $typeItems->count() }} items</span>
            </h2>

            <div class="space-y-1">
                @foreach ($typeItems as $item)
                <div class="flex items-center gap-3 p-3 rounded-xl hover:bg-gray-50 transition-colors group">
                    <span class="text-xl flex-shrink-0">{{ $item->type_icon }}</span>
                    <div class="flex-1 min-w-0">
                        <div class="font-medium text-gray-800 text-sm flex items-center gap-2">
                            {{ $item->name }}
                            @if (!$item->is_available)
                            <span class="badge bg-gray-100 text-gray-400 text-[10px]">hidden</span>
                            @endif
                        </div>
                        @if ($item->description)
                        <div class="text-xs text-gray-400 mt-0.5 truncate">{{ $item->description }}</div>
                        @endif
                        @if ($item->allergens)
                        <div class="text-xs text-red-500 mt-0.5">⚠ {{ implode(', ', $item->allergens) }}</div>
                        @endif
                    </div>
                    <div class="font-semibold text-gray-900 text-sm flex-shrink-0">£{{ number_format($item->base_price,2) }}</div>
                    <form method="POST" action="{{ route('menu.toggle', $item) }}" class="flex-shrink-0">
                        @csrf
                        <button type="submit"
                            class="relative inline-flex items-center h-5 w-9 rounded-full transition-colors duration-200 focus:outline-none {{ $item->is_available ? 'bg-emerald-500' : 'bg-gray-300' }}">
                            <span class="inline-block w-3.5 h-3.5 transform rounded-full bg-white shadow transition-transform duration-200 {{ $item->is_available ? 'translate-x-4' : 'translate-x-0.5' }}"></span>
                        </button>
                    </form>
                </div>
                @endforeach
            </div>
        </div>
        @endif
        @endforeach

        {{-- Composite pattern demo --}}
        <div class="card border-2 border-amber-200 bg-amber-50/50">
            <div class="flex items-center gap-2 mb-3">
                <span class="text-xl">🎁</span>
                <div>
                    <h2 class="font-semibold text-gray-900 text-sm">Composite Pattern Demo — Lunch Deal</h2>
                    <p class="text-xs text-gray-400 mt-0.5">ComboMealComposite treating items and bundles uniformly. Price = sum of children minus 15%.</p>
                </div>
            </div>
            <pre class="font-mono text-xs text-gray-700 bg-white rounded-xl p-4 border border-amber-100 overflow-x-auto">{{ $comboDisplay }}</pre>
            <div class="mt-3 flex justify-between items-center">
                <span class="text-xs text-amber-600 font-medium">Combo Price</span>
                <span class="font-bold text-amber-700">£{{ number_format($comboPrice,2) }}</span>
            </div>
        </div>
    </div>

    {{-- Add menu item --}}
    <div class="card sticky top-24 self-start">
        <h2 class="font-semibold text-gray-900 mb-1 flex items-center gap-2">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
            </svg>
            Add Menu Item
        </h2>
        <p class="text-xs text-gray-400 mb-5">Factory Method pattern</p>

        <form method="POST" action="{{ route('menu.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="form-label">Type</label>
                <select name="type" class="form-input" required>
                    <option value="">— Select type —</option>
                    <option value="starter">🥗 Starter</option>
                    <option value="main">🍽️ Main Course</option>
                    <option value="dessert">🍰 Dessert</option>
                    <option value="beverage">🥤 Beverage</option>
                    <option value="combo">🎁 Combo</option>
                </select>
            </div>
            <div>
                <label class="form-label">Name</label>
                <input type="text" name="name" class="form-input" placeholder="e.g. Grilled Salmon" required maxlength="120">
            </div>
            <div>
                <label class="form-label">Price (£)</label>
                <input type="number" name="base_price" class="form-input" step="0.01" min="0" placeholder="0.00" required>
            </div>
            <div>
                <label class="form-label">Description <span class="text-gray-400 font-normal">(optional)</span></label>
                <textarea name="description" class="form-input" rows="2" maxlength="500" placeholder="Short description..."></textarea>
            </div>
            <div>
                <label class="form-label">Allergens <span class="text-gray-400 font-normal">(comma-separated)</span></label>
                <input type="text" name="allergens" class="form-input" placeholder="gluten, dairy, nuts...">
            </div>
            <button class="btn btn-primary w-full justify-center">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Add to Menu
            </button>
        </form>
    </div>
</div>
@endsection
