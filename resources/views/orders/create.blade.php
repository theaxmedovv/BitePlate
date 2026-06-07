@extends('layouts.app')
@section('title', 'New Order — Table ' . $table->number)

@section('content')
<div class="max-w-5xl mx-auto">
<form method="POST" action="{{ route('orders.store') }}" id="orderForm">
@csrf
<input type="hidden" name="table_id" value="{{ $table->id }}">

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Top bar: staff + table info --}}
    <div class="lg:col-span-3 card">
        <div class="flex flex-col sm:flex-row gap-4 items-start sm:items-end">
            <div class="flex-1">
                <label class="form-label">Assigned Waiter / Staff</label>
                <select name="staff_id" class="form-input" required>
                    <option value="">— Select staff member —</option>
                    @foreach ($staff as $s)
                    <option value="{{ $s->id }}">{{ $s->name }} — {{ $s->role_label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-4 py-2 px-4 bg-orange-50 border border-orange-100 rounded-xl">
                <div class="text-right">
                    <div class="text-xs text-orange-400 font-medium uppercase tracking-wide">Table</div>
                    <div class="text-3xl font-bold text-orange-500 leading-none">{{ $table->number }}</div>
                </div>
                @if ($table->customer_name)
                <div class="border-l border-orange-200 pl-4">
                    <div class="text-xs text-orange-400 font-medium">Guest</div>
                    <div class="text-sm font-semibold text-orange-700">{{ $table->customer_name }}</div>
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Menu items --}}
    <div class="lg:col-span-2">
        <div class="card">
            <h2 class="font-semibold text-gray-900 mb-5 flex items-center gap-2">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                Select Items
            </h2>

            @foreach (['starter','main','dessert','beverage','combo'] as $type)
            @php $typeItems = $menuItems->where('type', $type); @endphp
            @if ($typeItems->isNotEmpty())
            <div class="mb-6">
                <h3 class="text-[11px] font-bold text-gray-400 uppercase tracking-widest mb-3">{{ ucfirst($type) }}s</h3>
                <div class="space-y-2">
                    @foreach ($typeItems as $item)
                    <div class="group flex items-center gap-3 p-3 rounded-xl border border-gray-100 hover:border-orange-200 hover:bg-orange-50/50 transition-all duration-150 item-row" data-item-id="{{ $item->id }}">
                        <span class="text-xl flex-shrink-0">{{ $item->type_icon }}</span>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm font-medium text-gray-800">{{ $item->name }}</div>
                            @if($item->allergens)
                            <div class="text-xs text-red-500 mt-0.5">⚠ {{ implode(', ', $item->allergens) }}</div>
                            @endif
                        </div>
                        <div class="text-sm font-semibold text-gray-700 flex-shrink-0">£{{ number_format($item->base_price,2) }}</div>
                        <div class="flex items-center gap-1 flex-shrink-0">
                            <input type="number" name="items[{{ $loop->index }}][quantity]"
                                min="0" max="10" value="0"
                                class="w-14 form-input text-center text-sm qty-input"
                                data-idx="{{ $loop->index }}"
                                oninput="syncItem(this, {{ $item->id }}, '{{ addslashes($item->name) }}', {{ $item->base_price }})">
                            <input type="hidden" name="items[{{ $loop->index }}][menu_item_id]" value="{{ $item->id }}" class="item-id-input">
                        </div>
                    </div>

                    {{-- Customisation row --}}
                    <div class="hidden ml-4 pl-4 border-l-2 border-orange-200 space-y-2 customisation-row pb-1" id="custom-{{ $loop->index }}">
                        <input type="text" name="items[{{ $loop->index }}][topping_name]"
                            placeholder="Extra topping (optional)" class="form-input text-xs py-1.5">
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="items[{{ $loop->index }}][topping_price]"
                                placeholder="Topping price £" step="0.01" min="0" class="form-input text-xs py-1.5">
                            <input type="text" name="items[{{ $loop->index }}][allergen_note]"
                                placeholder="Allergen note" class="form-input text-xs py-1.5">
                        </div>
                        <input type="text" name="items[{{ $loop->index }}][special_prep]"
                            placeholder="Special prep (e.g. well done, no onion)" class="form-input text-xs py-1.5">
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
            @endforeach
        </div>
    </div>

    {{-- Order summary --}}
    <div>
        <div class="card sticky top-24">
            <h2 class="font-semibold text-gray-900 mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                Order Summary
            </h2>

            <div id="summary-items" class="space-y-2 mb-4 min-h-[80px] flex flex-col justify-center">
                <p class="text-sm text-gray-400 text-center italic">No items selected</p>
            </div>

            <div class="border-t border-gray-100 pt-3 mb-4">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-600">Subtotal</span>
                    <span class="font-bold text-gray-900" id="summary-total">£0.00</span>
                </div>
                <p class="text-[11px] text-gray-400 mt-1">VAT & discounts applied at billing</p>
            </div>

            <button type="submit" class="btn btn-primary w-full justify-center mb-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Place Order
            </button>
            <a href="{{ route('tables.index') }}" class="btn btn-secondary w-full justify-center">
                Cancel
            </a>
        </div>
    </div>
</div>
</form>
</div>

<script>
const selectedItems = {};

function syncItem(input, id, name, price) {
    const qty = parseInt(input.value) || 0;
    const idx = input.dataset.idx;
    const customRow = document.getElementById('custom-' + idx);

    if (qty > 0) {
        selectedItems[id] = { name, price, qty };
        customRow.classList.remove('hidden');
    } else {
        delete selectedItems[id];
        customRow.classList.add('hidden');
    }
    renderSummary();
}

function renderSummary() {
    const container = document.getElementById('summary-items');
    const ids = Object.keys(selectedItems);

    if (!ids.length) {
        container.innerHTML = '<p class="text-sm text-gray-400 text-center italic">No items selected</p>';
        document.getElementById('summary-total').textContent = '£0.00';
        return;
    }

    let total = 0;
    container.innerHTML = ids.map(id => {
        const item = selectedItems[id];
        const line = item.price * item.qty;
        total += line;
        return `<div class="flex justify-between text-sm py-1 border-b border-gray-50">
            <span class="text-gray-700">${item.name} <span class="text-gray-400">×${item.qty}</span></span>
            <span class="font-medium text-gray-900">£${line.toFixed(2)}</span>
        </div>`;
    }).join('');

    document.getElementById('summary-total').textContent = '£' + total.toFixed(2);
}
</script>
@endsection
