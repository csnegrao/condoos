@extends('layouts.app')
@section('title', 'Minhas Cobranças')
@section('page-title', 'Minhas Cobranças')

@section('content')

{{-- Summary cards --}}
<div class="grid grid-cols-3 gap-4 mb-6">
    @foreach([
        ['Em aberto', $summary['pending'], 'amber'],
        ['Em atraso',  $summary['overdue'],  'red'],
        ['Pago',      $summary['paid'],    'green'],
    ] as [$label, $value, $color])
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-2">{{ $label }}</p>
        <p class="text-xl font-bold {{ $value > 0 && $color !== 'green' ? 'text-'.$color.'-600' : 'text-gray-900' }}">
            R$ {{ number_format($value, 2, ',', '.') }}
        </p>
    </div>
    @endforeach
</div>

{{-- Status filter --}}
<div class="flex gap-2 mb-5">
    @foreach(['all' => 'Todas', 'pending' => 'Pendentes', 'overdue' => 'Em atraso', 'paid' => 'Pagas', 'exempt' => 'Isentas'] as $val => $lbl)
    <a href="{{ request()->fullUrlWithQuery(['status' => $val]) }}"
       class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors
              {{ $status === $val ? 'text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}"
       style="{{ $status === $val ? 'background: '.$condo->primary_color : '' }}">
        {{ $lbl }}
    </a>
    @endforeach
</div>

{{-- Charges list --}}
@if($charges->isEmpty())
<div class="bg-white rounded-xl border border-gray-100 p-12 text-center">
    <div class="text-5xl mb-3">💰</div>
    <p class="text-gray-400 text-sm">Nenhuma cobrança encontrada.</p>
</div>
@else

{{-- Group by fee --}}
@foreach($charges->groupBy('fee_id') as $feeId => $feeCharges)
@php $fee = $feeCharges->first()->fee; $charge = $feeCharges->first(); @endphp
<div class="bg-white rounded-xl border border-gray-100 shadow-sm mb-4 overflow-hidden">
    {{-- Fee header --}}
    <div class="flex items-center justify-between px-5 py-3 bg-gray-50 border-b border-gray-100">
        <div>
            <p class="text-sm font-semibold text-gray-900">{{ $fee?->description ?? 'Cobrança avulsa' }}</p>
            <p class="text-xs text-gray-400">
                {{ $fee?->monthLabel() }}
                @if($fee?->due_date) · Venc. {{ $fee->due_date->format('d/m/Y') }} @endif
            </p>
        </div>
        <span class="text-xs px-2 py-0.5 rounded-full font-medium
            bg-{{ $charge->statusColor() }}-100 text-{{ $charge->statusColor() }}-700">
            {{ $charge->statusLabel() }}
        </span>
    </div>

    <div class="px-5 py-4">
        <div class="flex items-end justify-between">
            <div>
                <p class="text-2xl font-bold {{ $charge->status === 'overdue' ? 'text-red-600' : 'text-gray-900' }}">
                    R$ {{ number_format($charge->amount, 2, ',', '.') }}
                </p>

                @if($charge->status === 'paid')
                <p class="text-xs text-green-600 mt-1">
                    ✓ Pago em {{ $charge->paid_at?->format('d/m/Y') }}
                    @if($charge->payment_method) via {{ $charge->payment_method }} @endif
                </p>
                @elseif($charge->status === 'overdue')
                <p class="text-xs text-red-600 mt-1">
                    ⚠️ Venceu em {{ $charge->due_date->format('d/m/Y') }} ({{ $charge->due_date->diffForHumans() }})
                </p>
                @elseif($charge->status === 'pending')
                <p class="text-xs text-amber-600 mt-1">
                    ⏳ Vence em {{ $charge->due_date->format('d/m/Y') }}
                    @if($charge->due_date->isToday()) · <strong>Hoje!</strong>
                    @elseif($charge->due_date->isTomorrow()) · <strong>Amanhã</strong>
                    @else · {{ $charge->due_date->diffForHumans() }}
                    @endif
                </p>
                @elseif($charge->status === 'exempt')
                <p class="text-xs text-gray-500 mt-1">Isento {{ $charge->notes ? '· '.$charge->notes : '' }}</p>
                @endif
            </div>

            @if($charge->status === 'pending' || $charge->status === 'overdue')
            <div class="text-right">
                <p class="text-xs text-gray-400 mb-1">Para pagamento, entre em contato:</p>
                @if($condo->phone)
                <a href="tel:{{ $condo->phone }}" class="text-xs font-medium text-indigo-600 hover:underline block">
                    📞 {{ $condo->phone }}
                </a>
                @endif
                @if($condo->email)
                <a href="mailto:{{ $condo->email }}" class="text-xs font-medium text-indigo-600 hover:underline block">
                    ✉️ {{ $condo->email }}
                </a>
                @endif
            </div>
            @endif
        </div>
    </div>
</div>
@endforeach

@endif

@endsection
