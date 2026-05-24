@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- KPI cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    @foreach([
        ['Unidades',    $totalUnits,     'Total cadastradas', 'indigo', '🏢'],
        ['Ocupadas',    $occupiedUnits,  number_format($occupancyRate,1).'% ocupação', 'green', '✓'],
        ['Vagas',       $vacantUnits,    'Disponíveis', 'gray', '○'],
        ['Moradores',   $totalResidents, 'Ativos no sistema', 'blue', '👥'],
    ] as [$label, $value, $sub, $color, $icon])
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center justify-between mb-3">
            <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">{{ $label }}</span>
            <span class="text-lg">{{ $icon }}</span>
        </div>
        <p class="text-2xl font-bold text-gray-900">{{ $value }}</p>
        <p class="text-xs text-{{ $color }}-500 mt-1">{{ $sub }}</p>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- Occupancy bar --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-4">Taxa de Ocupação</h3>
        <div class="flex items-end gap-2 mb-3">
            <span class="text-3xl font-bold text-gray-900">{{ number_format($occupancyRate, 1) }}%</span>
            <span class="text-sm text-gray-400 pb-1">{{ $occupiedUnits }}/{{ $totalUnits }} unidades</span>
        </div>
        <div class="h-3 bg-gray-100 rounded-full overflow-hidden">
            <div class="h-full rounded-full transition-all"
                 style="width: {{ $occupancyRate }}%; background: {{ $condo->primary_color }}"></div>
        </div>

        @if($blocks->isNotEmpty())
            <div class="mt-4 space-y-2">
                @foreach($blocks as $block)
                    @php $bTotal = $block->units_count; $bOcc = $block->occupiedCount(); $bPct = $bTotal > 0 ? round($bOcc/$bTotal*100) : 0; @endphp
                    <div>
                        <div class="flex justify-between text-xs text-gray-500 mb-1">
                            <span>{{ $block->name }}</span>
                            <span>{{ $bOcc }}/{{ $bTotal }}</span>
                        </div>
                        <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-full rounded-full" style="width: {{ $bPct }}%; background: {{ $condo->primary_color }}"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Quick actions --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-4">Acesso rápido</h3>
        <div class="grid grid-cols-2 gap-2">
            @foreach([
                ['units.index',        '🏢', 'Unidades',      'indigo'],
                ['residents.index',    '👥', 'Moradores',     'blue'],
                ['fees.index',         '💰', 'Financeiro',    'green'],
                ['areas.index',        '📅', 'Áreas Comuns',  'purple'],
                ['occurrences.index',  '⚠',  'Ocorrências',   'amber'],
                ['visitors.index',     '🚪', 'Portaria',      'gray'],
            ] as [$route, $icon, $label, $color])
            <a href="{{ route($route, $condo->slug) }}"
               class="flex flex-col items-center gap-1.5 p-3 rounded-xl bg-{{ $color }}-50 hover:bg-{{ $color }}-100 transition-colors text-center">
                <span class="text-xl">{{ $icon }}</span>
                <span class="text-xs font-medium text-{{ $color }}-700">{{ $label }}</span>
            </a>
            @endforeach
        </div>
    </div>

    {{-- Recent units --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Últimas Unidades</h3>
            <a href="{{ route('units.index', $condo->slug) }}" class="text-xs text-indigo-600 hover:underline">Ver todas</a>
        </div>
        @if($recentUnits->isEmpty())
            <p class="text-xs text-gray-400 py-4 text-center">Nenhuma unidade cadastrada.</p>
        @else
            <div class="space-y-3">
                @foreach($recentUnits as $unit)
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2 min-w-0">
                        <div class="h-8 w-8 rounded-lg flex items-center justify-center text-white text-xs font-bold shrink-0"
                             style="background: {{ $condo->primary_color }}">
                            {{ substr($unit->number, 0, 2) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-xs font-medium text-gray-900 truncate">{{ $unit->shortName() }}</p>
                            <p class="text-xs text-gray-400">{{ $unit->typeLabel() }}</p>
                        </div>
                    </div>
                    <span class="text-xs px-2 py-0.5 rounded-full font-medium shrink-0
                        bg-{{ $unit->statusColor() }}-100 text-{{ $unit->statusColor() }}-700">
                        {{ $unit->statusLabel() }}
                    </span>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

@endsection
