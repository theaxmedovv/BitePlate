@extends('layouts.app')
@section('title', 'Kitchen Queue')

@section('header-actions')
    <div class="flex items-center gap-2 px-3 py-1.5 bg-gray-100 rounded-xl text-xs text-gray-600 font-medium">
        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse inline-block"></span>
        Live Queue
    </div>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    {{-- Active queue --}}
    <div class="lg:col-span-2 space-y-4">
        @if ($pending->isEmpty())
            <div class="card flex flex-col items-center justify-center py-16 text-center">
                <div class="w-16 h-16 bg-emerald-100 rounded-2xl flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-emerald-500" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <p class="font-semibold text-gray-700">Queue is empty</p>
                <p class="text-sm text-gray-400 mt-1">All orders are caught up!</p>
            </div>
        @else
        @foreach ($pending as $cmd)
        @php $order = $cmd->order; @endphp
        <div class="bg-white rounded-2xl border-2 {{ $cmd->priority === 1 ? 'border-red-300' : 'border-gray-100' }} shadow-sm overflow-hidden">
            @if ($cmd->priority === 1)
            <div class="bg-red-500 px-4 py-2 flex items-center gap-2">
                <svg class="w-4 h-4 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/>
                </svg>
                <span class="text-white text-xs font-bold tracking-wide">EXPEDITED — HIGH PRIORITY</span>
            </div>
            @endif

            <div class="p-5">
                <div class="flex items-start justify-between mb-4">
                    <div>
                        <div class="font-bold text-gray-900 text-lg">Order #{{ $order->id }}</div>
                        <div class="text-sm text-gray-500 mt-0.5">
                            Table {{ $order->table->number }}
                            @if($order->table->customer_name) — {{ $order->table->customer_name }} @endif
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Received at {{ $order->created_at->format('H:i') }}
                        </div>
                    </div>
                    <span class="badge {{ $order->status_badge }} text-xs px-3 py-1">{{ str_replace('_',' ',ucfirst($order->status)) }}</span>
                </div>

                {{-- Items --}}
                <div class="bg-gray-50 rounded-xl p-3 mb-4 space-y-2">
                    @foreach ($order->orderItems as $oi)
                    <div class="flex items-center gap-2.5 text-sm">
                        <span class="text-base">{{ $oi->menuItem->type_icon }}</span>
                        <span class="text-gray-800 font-medium flex-1">{{ $oi->menuItem->name }}</span>
                        <span class="text-gray-500 text-xs">×{{ $oi->quantity }}</span>
                        @if ($oi->hasAllergenFlag())
                        <span class="badge bg-red-100 text-red-600 text-[10px]">⚠ {{ $oi->getAllergenFlagNote() }}</span>
                        @endif
                    </div>
                    @endforeach
                </div>

                {{-- Actions --}}
                <div class="flex gap-2 flex-wrap">
                    @if ($order->status !== 'preparing')
                    <form method="POST" action="{{ route('kitchen.execute') }}">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                        <input type="hidden" name="command_type" value="prepare">
                        <button class="btn btn-green text-xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Prepare
                        </button>
                    </form>
                    @endif

                    <form method="POST" action="{{ route('kitchen.execute') }}">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                        <input type="hidden" name="command_type" value="expedite">
                        <button class="btn btn-primary text-xs">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/>
                            </svg>
                            Expedite
                        </button>
                    </form>

                    @if ($order->status === 'preparing')
                    <form method="POST" action="{{ route('orders.mark-ready', $order) }}">
                        @csrf
                        <button class="btn btn-blue text-xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            Mark Ready
                        </button>
                    </form>
                    @endif

                    <form method="POST" action="{{ route('kitchen.undo') }}">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                        <button class="btn btn-secondary text-xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                            </svg>
                            Undo
                        </button>
                    </form>

                    <form method="POST" action="{{ route('kitchen.execute') }}">
                        @csrf
                        <input type="hidden" name="order_id" value="{{ $order->id }}">
                        <input type="hidden" name="command_type" value="cancel">
                        <button class="btn btn-danger text-xs">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Cancel
                        </button>
                    </form>
                </div>
            </div>
        </div>
        @endforeach
        @endif
    </div>

    {{-- Command history --}}
    <div class="card">
        <h2 class="font-semibold text-gray-900 mb-4 flex items-center gap-2">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Command History
        </h2>
        <div class="space-y-1">
            @forelse ($history as $h)
            <div class="flex items-center gap-2.5 p-2.5 rounded-xl {{ $h->status === 'undone' ? 'opacity-40' : 'hover:bg-gray-50' }} transition-colors">
                <div class="w-6 h-6 rounded-lg flex items-center justify-center flex-shrink-0
                    {{ $h->command_type === 'cancel' ? 'bg-red-100' : ($h->command_type === 'expedite' ? 'bg-orange-100' : 'bg-emerald-100') }}">
                    <svg class="w-3 h-3 {{ $h->command_type === 'cancel' ? 'text-red-500' : ($h->command_type === 'expedite' ? 'text-orange-500' : 'text-emerald-500') }}"
                         fill="currentColor" viewBox="0 0 20 20">
                        @if ($h->command_type === 'cancel')
                        <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        @elseif ($h->command_type === 'expedite')
                        <path fill-rule="evenodd" d="M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z" clip-rule="evenodd"/>
                        @else
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" clip-rule="evenodd"/>
                        @endif
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-xs font-medium text-gray-700">{{ ucfirst($h->command_type) }} #{{ $h->order_id }}</p>
                    @if ($h->status === 'undone')
                    <p class="text-[10px] text-gray-400">undone</p>
                    @endif
                </div>
                <span class="text-[10px] text-gray-400 flex-shrink-0">{{ $h->created_at->format('H:i') }}</span>
            </div>
            @empty
            <p class="text-sm text-gray-400 text-center py-8 italic">No commands yet</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
