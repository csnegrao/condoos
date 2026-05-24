@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')

{{-- Stats --}}
<div class="grid grid-cols-2 lg:grid-cols-3 xl:grid-cols-6 gap-4 mb-8">
    @foreach([
        ['Condomínios',  $stats['total_condos'],    'total',   '🏢', 'indigo'],
        ['Ativos',       $stats['active_condos'],   'ativos',  '✅', 'green'],
        ['Usuários',     $stats['total_users'],      'total',   '👥', 'blue'],
        ['Unidades',     $stats['total_units'],      'total',   '🏠', 'violet'],
        ['Em atraso',    $stats['overdue_charges'],  'cobranças','⚠️', 'red'],
        ['Arrecadado',   'R$ '.number_format($stats['paid_this_month'],2,',','.'), 'este mês', '💰', 'emerald'],
    ] as [$label, $value, $sub, $icon, $color])
    <div class="bg-slate-900 rounded-xl border border-slate-800 p-4">
        <div class="flex items-center justify-between mb-2">
            <p class="text-xs text-slate-400 font-medium uppercase tracking-wider">{{ $label }}</p>
            <span class="text-base">{{ $icon }}</span>
        </div>
        <p class="text-xl font-bold text-white">{{ $value }}</p>
        <p class="text-xs text-slate-500 mt-0.5">{{ $sub }}</p>
    </div>
    @endforeach
</div>

<div class="grid lg:grid-cols-3 gap-6">
    {{-- Recent condos --}}
    <div class="lg:col-span-2 bg-slate-900 rounded-xl border border-slate-800 overflow-hidden">
        <div class="flex items-center justify-between px-5 py-4 border-b border-slate-800">
            <h2 class="text-sm font-semibold text-white">Condomínios recentes</h2>
            <a href="{{ route('admin.condos.index') }}" class="text-xs text-indigo-400 hover:text-indigo-300 transition-colors">Ver todos →</a>
        </div>
        <div class="divide-y divide-slate-800">
            @forelse($recentCondos as $condo)
            <div class="flex items-center justify-between px-5 py-3">
                <div class="flex items-center gap-3">
                    <div class="h-8 w-8 rounded-lg flex items-center justify-center text-white text-xs font-bold shrink-0"
                         style="background: {{ $condo->primary_color ?? '#4F46E5' }}">
                        {{ strtoupper(substr($condo->name, 0, 2)) }}
                    </div>
                    <div>
                        <p class="text-sm font-medium text-white">{{ $condo->name }}</p>
                        <p class="text-xs text-slate-500">
                            {{ $condo->slug }}
                            @if($condo->city) · {{ $condo->city }}/{{ $condo->state }} @endif
                        </p>
                    </div>
                </div>
                <div class="flex items-center gap-4 text-right">
                    <div class="text-xs text-slate-400 hidden sm:block">
                        <p>{{ $condo->users_count }} usuários</p>
                        <p>{{ $condo->units_count }} unidades</p>
                    </div>
                    <span class="text-xs px-2 py-0.5 rounded-full font-medium
                        {{ $condo->is_active ? 'bg-green-500/10 text-green-400 border border-green-500/20' : 'bg-red-500/10 text-red-400 border border-red-500/20' }}">
                        {{ $condo->is_active ? 'Ativo' : 'Inativo' }}
                    </span>
                    <a href="{{ route('admin.condos.show', $condo->id) }}"
                       class="text-slate-400 hover:text-white transition-colors">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </a>
                </div>
            </div>
            @empty
            <div class="px-5 py-8 text-center text-slate-500 text-sm">Nenhum condomínio cadastrado.</div>
            @endforelse
        </div>
    </div>

    {{-- Quick actions --}}
    <div class="space-y-4">
        <div class="bg-slate-900 rounded-xl border border-slate-800 p-5">
            <h2 class="text-sm font-semibold text-white mb-4">Ações rápidas</h2>
            <div class="space-y-2">
                <a href="{{ route('admin.condos.create') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg bg-indigo-600 hover:bg-indigo-700 transition-colors text-sm font-semibold text-white">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Novo condomínio
                </a>
                <a href="{{ route('admin.condos.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg border border-slate-700 hover:bg-slate-800 transition-colors text-sm text-slate-300">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    Listar condomínios
                </a>
            </div>
        </div>

        <div class="bg-slate-900 rounded-xl border border-slate-800 p-5">
            <h2 class="text-sm font-semibold text-white mb-3">Visão geral</h2>
            <div class="space-y-3">
                <div class="flex justify-between items-center text-sm">
                    <span class="text-slate-400">Taxa de ocupação</span>
                    <span class="font-semibold text-white">
                        {{ $stats['total_condos'] > 0 ? round($stats['active_condos'] / $stats['total_condos'] * 100) : 0 }}% ativos
                    </span>
                </div>
                <div class="w-full bg-slate-800 rounded-full h-1.5">
                    <div class="bg-indigo-500 h-1.5 rounded-full"
                         style="width: {{ $stats['total_condos'] > 0 ? round($stats['active_condos'] / $stats['total_condos'] * 100) : 0 }}%"></div>
                </div>
                <div class="flex justify-between items-center text-sm pt-1">
                    <span class="text-slate-400">Cobranças em atraso</span>
                    <span class="font-semibold {{ $stats['overdue_charges'] > 0 ? 'text-red-400' : 'text-green-400' }}">
                        {{ $stats['overdue_charges'] }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
