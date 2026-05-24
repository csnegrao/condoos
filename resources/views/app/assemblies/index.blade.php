@extends('layouts.app')
@section('title', 'Assembleias')
@section('page-title', 'Assembleias')

@section('content')

@php $user = auth()->user(); @endphp

<div class="flex items-center justify-between mb-6">
    <div class="flex gap-2">
        @foreach([''=>'Todas','draft'=>'Rascunho','open'=>'Abertas','closed'=>'Encerradas'] as $val => $lbl)
        <a href="{{ request()->fullUrlWithQuery(['status' => $val]) }}"
           class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors
                  {{ request('status', '') === $val ? 'text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}"
           style="{{ request('status', '') === $val ? 'background:'.$condo->primary_color : '' }}">
            {{ $lbl }}
        </a>
        @endforeach
    </div>

    @if($user->isAdmin())
    <a href="{{ route('assemblies.create', $condo->slug) }}"
       class="flex items-center gap-2 px-4 py-2 rounded-lg text-sm font-semibold text-white transition-opacity hover:opacity-90"
       style="background: {{ $condo->primary_color }}">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        Nova Assembleia
    </a>
    @endif
</div>

@if($assemblies->isEmpty())
<div class="bg-white rounded-xl border border-gray-100 p-12 text-center">
    <div class="text-5xl mb-3">🏛️</div>
    <p class="text-gray-400 text-sm">Nenhuma assembleia encontrada.</p>
    @if($user->isAdmin())
    <a href="{{ route('assemblies.create', $condo->slug) }}"
       class="mt-4 inline-block text-sm font-medium text-indigo-600 hover:underline">
        Criar primeira assembleia →
    </a>
    @endif
</div>
@else
<div class="space-y-3">
    @foreach($assemblies as $assembly)
    <a href="{{ route('assemblies.show', [$condo->slug, $assembly->id]) }}"
       class="block bg-white rounded-xl border border-gray-100 shadow-sm p-5 hover:border-indigo-200 hover:shadow-md transition-all">
        <div class="flex items-start justify-between gap-4">
            <div class="flex items-start gap-4 min-w-0">
                <div class="text-2xl shrink-0 mt-0.5">{{ $assembly->typeIcon() }}</div>
                <div class="min-w-0">
                    <h3 class="font-semibold text-gray-900 truncate">{{ $assembly->title }}</h3>
                    <p class="text-sm text-gray-500 mt-0.5">
                        {{ $assembly->date->format('d/m/Y') }} às {{ substr($assembly->time, 0, 5) }}
                        · {{ $assembly->typeLabel() }}
                        @if($assembly->location) · {{ $assembly->location }} @endif
                    </p>
                    @if($assembly->description)
                    <p class="text-xs text-gray-400 mt-1 truncate">{{ $assembly->description }}</p>
                    @endif
                    <div class="flex items-center gap-3 mt-2">
                        <span class="text-xs text-gray-400">
                            {{ $assembly->agendaItems->count() }} {{ $assembly->agendaItems->count() === 1 ? 'item' : 'itens' }} na pauta
                        </span>
                        @if($assembly->isClosed())
                        <span class="text-xs text-gray-400">· Encerrada {{ $assembly->closed_at->diffForHumans() }}</span>
                        @elseif($assembly->isOpen())
                        <span class="text-xs text-green-600 font-medium">· Votação aberta</span>
                        @endif
                    </div>
                </div>
            </div>
            <span class="shrink-0 text-xs px-2.5 py-1 rounded-full font-medium
                bg-{{ $assembly->statusColor() }}-100 text-{{ $assembly->statusColor() }}-700">
                {{ $assembly->statusLabel() }}
            </span>
        </div>
    </a>
    @endforeach
</div>

@if($assemblies->hasPages())
<div class="mt-5">{{ $assemblies->links() }}</div>
@endif
@endif

@endsection
