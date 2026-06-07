@extends('layouts.app')
@section('title', 'Reports & Analytics')

@section('header-actions')
    <a href="{{ route('reports.history') }}" class="btn btn-secondary text-xs">
        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        Full Log
    </a>
@endsection

@section('content')
{{-- Stats --}}
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <div class="card">
        <div class="flex items-start justify-between mb-4">
            <div class="w-10 h-10 bg-emerald-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <span class="badge bg-emerald-50 text-emerald-600">All time</span>
        </div>
        <div class="text-2xl font-bold text-emerald-600">£{{ number_format($totalRevenue,2) }}</div>
        <div class="text-sm text-gray-500 mt-1">Total Revenue</div>
    </div>

    <div class="card">
        <div class="flex items-start justify-between mb-4">
            <div class="w-10 h-10 bg-orange-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                </svg>
            </div>
            <span class="badge bg-orange-50 text-orange-600">Popular</span>
        </div>
        <div class="text-base font-bold text-orange-600 truncate">{{ $mostOrdered ?? '—' }}</div>
        <div class="text-sm text-gray-500 mt-1">Most Ordered Dish</div>
    </div>

    <div class="card">
        <div class="flex items-start justify-between mb-4">
            <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
            </div>
            <span class="badge bg-purple-50 text-purple-600">Variety</span>
        </div>
        <div class="text-2xl font-bold text-purple-600">{{ count($topDishes) }}</div>
        <div class="text-sm text-gray-500 mt-1">Distinct Dishes Sold</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    {{-- Top dishes chart --}}
    <div class="card">
        <h2 class="font-semibold text-gray-900 mb-5 flex items-center gap-2">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            Top 10 Dishes
            <span class="ml-auto text-xs text-gray-400 font-normal">Iterator Pattern</span>
        </h2>

        @if (empty($topDishes))
            <div class="flex flex-col items-center justify-center py-12 text-center">
                <div class="w-12 h-12 bg-gray-100 rounded-2xl flex items-center justify-center mb-3">
                    <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10"/>
                    </svg>
                </div>
                <p class="text-sm text-gray-500 font-medium">No data yet</p>
                <p class="text-xs text-gray-400 mt-0.5">Orders will appear here</p>
            </div>
        @else
        @php $max = max($topDishes); $rank = 1; @endphp
        <div class="space-y-3">
            @foreach ($topDishes as $dish => $count)
            <div class="flex items-center gap-3">
                <span class="text-[11px] font-bold text-gray-400 w-4 flex-shrink-0">{{ $rank++ }}</span>
                <div class="text-xs text-gray-700 w-36 truncate font-medium">{{ $dish }}</div>
                <div class="flex-1 bg-gray-100 rounded-full h-2 overflow-hidden">
                    <div class="bg-gradient-to-r from-orange-400 to-orange-500 h-2 rounded-full transition-all"
                         style="width:{{ ($count / $max) * 100 }}%"></div>
                </div>
                <span class="text-xs font-semibold text-gray-700 w-6 text-right">{{ $count }}</span>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Recent orders --}}
    <div class="card">
        <h2 class="font-semibold text-gray-900 mb-5 flex items-center gap-2">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Recent Orders
        </h2>

        @forelse ($recentOrders as $rec)
        <div class="flex items-center justify-between py-2.5 border-b border-gray-50 last:border-0">
            <div>
                <div class="text-sm font-semibold text-gray-800">Table {{ $rec->table_number }}</div>
                <div class="text-xs text-gray-400 mt-0.5">{{ $rec->staff_name }}</div>
            </div>
            <div class="text-right">
                <div class="font-semibold text-gray-900 text-sm">£{{ number_format($rec->total,2) }}</div>
                <div class="text-xs text-gray-400 mt-0.5">{{ $rec->created_at->format('d M · H:i') }}</div>
            </div>
        </div>
        @empty
        <div class="flex flex-col items-center justify-center py-12 text-center">
            <p class="text-sm text-gray-500 font-medium">No orders logged yet</p>
            <p class="text-xs text-gray-400 mt-0.5">Completed orders will appear here</p>
        </div>
        @endforelse
    </div>
</div>

{{-- Filter --}}
<div class="card">
    <h2 class="font-semibold text-gray-900 mb-1 flex items-center gap-2">
        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"/>
        </svg>
        Filter Order History
    </h2>
    <p class="text-xs text-gray-400 mb-5">Singleton + Iterator patterns</p>

    <form method="GET" action="{{ route('reports.history') }}" class="flex gap-4 items-end flex-wrap">
        <div>
            <label class="form-label">From date</label>
            <input type="date" name="from" class="form-input" value="{{ request('from') }}">
        </div>
        <div>
            <label class="form-label">To date</label>
            <input type="date" name="to" class="form-input" value="{{ request('to') }}">
        </div>
        <div>
            <label class="form-label">Table #</label>
            <input type="number" name="table" class="form-input w-28" min="1" value="{{ request('table') }}">
        </div>
        <button class="btn btn-primary">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
            Search
        </button>
        @if(request('from') || request('to') || request('table'))
        <a href="{{ route('reports.history') }}" class="btn btn-secondary text-xs">Clear</a>
        @endif
    </form>
</div>
@endsection
