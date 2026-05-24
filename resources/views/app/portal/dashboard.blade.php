@extends('layouts.app')
@section('title', 'Meu Portal')
@section('page-title', 'Meu Portal')

@section('content')

@php $user = auth()->user(); @endphp

{{-- Unit card + financial summary --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5 mb-6">

    {{-- Unit info --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center gap-4 mb-5">
            <div class="h-14 w-14 rounded-2xl flex items-center justify-center text-white text-xl font-bold shrink-0"
                 style="background: {{ $condo->primary_color }}">
                {{ $unit ? substr($unit->number, 0, 3) : '?' }}
            </div>
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Minha Unidade</p>
                @if($unit)
                    <h2 class="text-lg font-bold text-gray-900">{{ $unit->shortName() }}</h2>
                    <p class="text-xs text-gray-500">{{ $unit->typeLabel() }}{{ $unit->floor ? ' · ' . $unit->floor . 'º andar' : '' }}</p>
                @else
                    <p class="text-sm text-gray-400">Sem unidade vinculada</p>
                @endif
            </div>
        </div>

        @if($unit)
        <div class="space-y-2 text-sm">
            @if($unit->area_sqm)
            <div class="flex justify-between items-center py-1.5 border-b border-gray-50">
                <span class="text-gray-500">Área</span>
                <span class="font-medium text-gray-900">{{ $unit->area_sqm }} m²</span>
            </div>
            @endif
            @if($unit->fraction)
            <div class="flex justify-between items-center py-1.5 border-b border-gray-50">
                <span class="text-gray-500">Fração</span>
                <span class="font-medium text-gray-900">{{ $unit->fraction }}%</span>
            </div>
            @endif
            <div class="flex justify-between items-center py-1.5">
                <span class="text-gray-500">Tipo</span>
                <span class="font-medium text-gray-900">{{ $user->roleLabel() }}</span>
            </div>
        </div>
        @endif

        <a href="{{ route('portal.profile', $condo->slug) }}"
           class="mt-4 flex items-center justify-center gap-1.5 w-full rounded-lg border border-gray-200 py-2 text-xs font-medium text-gray-600 hover:bg-gray-50 transition-colors">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
            Editar perfil
        </a>
    </div>

    {{-- Financial --}}
    <div class="lg:col-span-2 grid grid-cols-1 sm:grid-cols-3 gap-4">
        @foreach([
            ['Em aberto', $totalPending, 'Pendente / vencendo', 'amber', '⏳'],
            ['Em atraso',  $totalOverdue,  'Requer atenção',      'red',   '⚠️'],
            ['Pago',      $totalPaid,    'Últimas cobranças',    'green', '✓'],
        ] as [$label, $value, $sub, $color, $icon])
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-3">
                <span class="text-xs font-medium text-gray-500 uppercase tracking-wider">{{ $label }}</span>
                <span class="text-lg">{{ $icon }}</span>
            </div>
            <p class="text-2xl font-bold {{ $value > 0 && $color !== 'green' ? 'text-'.$color.'-600' : 'text-gray-900' }}">
                R$ {{ number_format($value, 2, ',', '.') }}
            </p>
            <p class="text-xs text-gray-400 mt-1">{{ $sub }}</p>
        </div>
        @endforeach

        @if($totalOverdue > 0)
        <div class="sm:col-span-3 bg-red-50 border border-red-200 rounded-xl p-4 flex items-start gap-3">
            <span class="text-xl shrink-0">⚠️</span>
            <div>
                <p class="text-sm font-semibold text-red-700">Você tem cobranças em atraso</p>
                <p class="text-xs text-red-600 mt-0.5">
                    Total de R$ {{ number_format($totalOverdue, 2, ',', '.') }} em atraso. Entre em contato com a administração.
                </p>
                <a href="{{ route('portal.charges', $condo->slug) }}"
                   class="mt-2 inline-block text-xs font-semibold text-red-700 underline underline-offset-2">
                    Ver cobranças →
                </a>
            </div>
        </div>
        @endif
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- Recent charges --}}
    <div class="lg:col-span-2 space-y-4">

        {{-- Upcoming reservations --}}
        @if($upcomingReservations->isNotEmpty())
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Próximas Reservas</h3>
                <a href="{{ route('reservations.index', $condo->slug) }}" class="text-xs text-indigo-600 hover:underline">Ver todas →</a>
            </div>
            <div class="space-y-2">
                @foreach($upcomingReservations as $res)
                <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                    <div class="flex items-center gap-3">
                        <span class="text-xl">{{ $res->area?->icon }}</span>
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $res->area?->name }}</p>
                            <p class="text-xs text-gray-500">{{ $res->date->format('d/m/Y') }} · {{ $res->timeRange() }}</p>
                        </div>
                    </div>
                    <span class="text-xs px-2 py-0.5 rounded-full font-medium
                        bg-{{ $res->statusColor() }}-100 text-{{ $res->statusColor() }}-700">
                        {{ $res->statusLabel() }}
                    </span>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Recent charges --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Cobranças Recentes</h3>
                <a href="{{ route('portal.charges', $condo->slug) }}" class="text-xs text-indigo-600 hover:underline">Ver todas →</a>
            </div>

            @if($charges->isEmpty())
                <p class="text-sm text-gray-400 text-center py-4">Nenhuma cobrança registrada.</p>
            @else
                <div class="space-y-2">
                    @foreach($charges->take(6) as $charge)
                    <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                        <div>
                            <p class="text-sm font-medium text-gray-900">{{ $charge->fee?->description }}</p>
                            <p class="text-xs text-gray-400">Venc. {{ $charge->due_date->format('d/m/Y') }}
                                @if($charge->paid_at) · Pago {{ $charge->paid_at->format('d/m/Y') }} @endif
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold {{ $charge->status === 'overdue' ? 'text-red-600' : 'text-gray-900' }}">
                                R$ {{ number_format($charge->amount, 2, ',', '.') }}
                            </p>
                            <span class="text-xs px-1.5 py-0.5 rounded-full font-medium
                                bg-{{ $charge->statusColor() }}-100 text-{{ $charge->statusColor() }}-700">
                                {{ $charge->statusLabel() }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Announcements --}}
    <div>
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Comunicados</h3>
                <a href="{{ route('announcements.index', $condo->slug) }}" class="text-xs text-indigo-600 hover:underline">Ver todos →</a>
            </div>

            @if($announcements->isEmpty())
                <p class="text-sm text-gray-400 text-center py-4">Nenhum comunicado.</p>
            @else
                <div class="space-y-3">
                    @foreach($announcements as $a)
                    <div class="pb-3 border-b border-gray-50 last:border-0">
                        <div class="flex items-start gap-2">
                            @if($a->pinned)<span class="text-sm shrink-0">📌</span>@endif
                            <div class="min-w-0">
                                <p class="text-sm font-medium text-gray-900 leading-snug">{{ Str::limit($a->title, 50) }}</p>
                                <p class="text-xs text-gray-400 mt-0.5">{{ $a->created_at->diffForHumans() }}</p>
                                @if($a->priority === 'urgent')
                                <span class="text-xs px-1.5 py-0.5 rounded-full bg-red-100 text-red-700 font-medium">Urgente</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Quick links --}}
        <div class="mt-4 bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Acesso rápido</h3>
            <div class="space-y-1">
                <a href="{{ route('reservations.index', $condo->slug) }}"
                   class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-colors">
                    🏊 Reservar área comum
                </a>
                <a href="{{ route('occurrences.index', $condo->slug) }}"
                   class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-colors">
                    📋 Abrir ocorrência
                </a>
                <a href="{{ route('portal.charges', $condo->slug) }}"
                   class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm text-gray-600 hover:bg-gray-50 hover:text-gray-900 transition-colors">
                    💰 Ver cobranças
                </a>
            </div>
        </div>
    </div>

</div>

@endsection
