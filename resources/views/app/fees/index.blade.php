@extends('layouts.app')
@section('title', 'Taxas Condominiais')
@section('page-title', 'Taxas Condominiais')

@section('header-actions')
    <a href="{{ route('fees.create', $condo->slug) }}"
       class="rounded-lg px-4 py-2 text-sm font-semibold text-white"
       style="background: {{ $condo->primary_color }}">
        + Nova taxa
    </a>
@endsection

@section('content')

{{-- Month / Year filter --}}
<div class="flex items-center gap-3 mb-5">
    <form method="GET" class="flex items-center gap-2">
        <select name="month" onchange="this.form.submit()"
                class="rounded-lg border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-400">
            @foreach(range(1,12) as $m)
                <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::create(null,$m)->translatedFormat('F') }}
                </option>
            @endforeach
        </select>
        <select name="year" onchange="this.form.submit()"
                class="rounded-lg border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-400">
            @foreach(range(now()->year-2, now()->year+1) as $y)
                <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
            @endforeach
        </select>
    </form>

    @if($shouldBeOverdue > 0)
        <form method="POST" action="{{ route('fees.sync-all-overdue', $condo->slug) }}">
            @csrf
            <button type="submit"
                    class="flex items-center gap-1.5 rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-medium text-red-600 hover:bg-red-100 transition-colors">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.538-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                </svg>
                Marcar {{ $shouldBeOverdue }} em atraso
            </button>
        </form>
    @endif
</div>

{{-- KPI summary --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @foreach([
        ['Cobrado', $totalBilled,  'Total lançado',      'indigo'],
        ['Recebido', $totalPaid,   'Confirmado pago',    'green'],
        ['Pendente', $totalPending,'Aguardando pagamento','amber'],
        ['Em atraso', $totalOverdue,'Inadimplência',     'red'],
    ] as [$label, $value, $sub, $color])
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-2">{{ $label }}</p>
        <p class="text-2xl font-bold text-gray-900">R$ {{ number_format($value, 2, ',', '.') }}</p>
        <p class="text-xs text-{{ $color }}-500 mt-1">{{ $sub }}</p>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- Fees list --}}
    <div class="lg:col-span-2 space-y-3">
        @forelse($fees as $fee)
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-start justify-between gap-3 mb-4">
                <div>
                    <h3 class="font-semibold text-gray-900">{{ $fee->description }}</h3>
                    <p class="text-xs text-gray-400 mt-0.5">
                        {{ $fee->monthLabel() }} · Venc. {{ $fee->due_date->format('d/m/Y') }}
                        · {{ $fee->distribution === 'flat' ? 'Valor fixo' : 'Proporcional' }}
                    </p>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    <span class="text-xs px-2 py-0.5 rounded-full font-medium
                        bg-{{ $fee->statusColor() }}-100 text-{{ $fee->statusColor() }}-700">
                        {{ $fee->statusLabel() }}
                    </span>
                    <a href="{{ route('fees.show', [$condo->slug, $fee->id]) }}"
                       class="text-xs text-indigo-600 hover:underline font-medium">Ver detalhes →</a>
                </div>
            </div>

            {{-- Progress bar --}}
            @php $pct = $fee->totalBilled() > 0 ? round($fee->totalPaid() / $fee->totalBilled() * 100) : 0; @endphp
            <div class="mb-3">
                <div class="flex justify-between text-xs text-gray-500 mb-1">
                    <span>{{ $pct }}% recebido</span>
                    <span>{{ $fee->paidCount() }}/{{ $fee->totalUnits() }} unidades</span>
                </div>
                <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                    <div class="h-full rounded-full bg-green-400 transition-all" style="width: {{ $pct }}%"></div>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-3 text-center">
                @foreach([
                    ['Pago', 'R$ '.number_format($fee->totalPaid(),2,',','.'), 'green'],
                    ['Pendente', 'R$ '.number_format($fee->totalPending(),2,',','.'), 'amber'],
                    ['Isento', $fee->charges()->where('status','exempt')->count().' un.', 'gray'],
                ] as [$lbl, $val, $col])
                <div class="bg-{{ $col }}-50 rounded-lg p-2">
                    <p class="text-xs text-{{ $col }}-600 font-medium">{{ $lbl }}</p>
                    <p class="text-sm font-bold text-{{ $col }}-800">{{ $val }}</p>
                </div>
                @endforeach
            </div>
        </div>
        @empty
        <div class="bg-white rounded-xl border border-gray-100 p-16 text-center">
            <div class="text-5xl mb-3">💰</div>
            <p class="text-gray-400 text-sm">Nenhuma taxa lançada para este período.</p>
            <a href="{{ route('fees.create', $condo->slug) }}"
               class="mt-3 inline-block text-sm text-indigo-600 hover:underline">
                Lançar primeira taxa →
            </a>
        </div>
        @endforelse
    </div>

    {{-- Inadimplentes --}}
    <div class="space-y-4">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-4">
                Inadimplentes {{ $overdueUnits->count() > 0 ? '('.$overdueUnits->count().')' : '' }}
            </h3>

            @if($overdueUnits->isEmpty())
                <div class="text-center py-6">
                    <div class="text-3xl mb-2">✅</div>
                    <p class="text-xs text-gray-400">Sem inadimplência registrada.</p>
                </div>
            @else
                <div class="space-y-2">
                    @foreach($overdueUnits as $unitId => $charges)
                        @php $unit = $charges->first()->unit; @endphp
                        <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                            <div>
                                <p class="text-sm font-medium text-gray-900">
                                    {{ $unit?->shortName() ?? 'Un. '.$unitId }}
                                </p>
                                <p class="text-xs text-gray-400">{{ $charges->count() }} cobrança(s)</p>
                            </div>
                            <p class="text-sm font-bold text-red-600">
                                R$ {{ number_format($charges->sum('amount'), 2, ',', '.') }}
                            </p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

</div>

@endsection
