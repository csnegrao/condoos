@extends('layouts.app')
@section('title', 'Unidades')
@section('page-title', 'Unidades')

@section('header-actions')
    <a href="{{ route('units.create', $condo->slug) }}"
       class="rounded-lg px-4 py-2 text-sm font-semibold text-white"
       style="background: {{ $condo->primary_color }}">
        + Nova unidade
    </a>
@endsection

@section('content')

<div class="grid grid-cols-1 xl:grid-cols-4 gap-5">

    {{-- Left: filters + blocks manager --}}
    <div class="space-y-4">

        {{-- Stats --}}
        <div class="grid grid-cols-3 xl:grid-cols-1 gap-3">
            @foreach([
                ['all', 'Todas', $counts['all'], 'gray'],
                ['occupied', 'Ocupadas', $counts['occupied'], 'green'],
                ['vacant', 'Vagas', $counts['vacant'], 'amber'],
            ] as [$val, $label, $count, $color])
            <a href="{{ request()->fullUrlWithQuery(['status' => $val, 'block_id' => $blockId]) }}"
               class="flex items-center justify-between bg-white rounded-xl border p-4 hover:shadow-sm transition-shadow
                      {{ $status === $val ? 'border-' . $color . '-300 shadow-sm' : 'border-gray-100' }}">
                <div>
                    <p class="text-xs text-gray-500">{{ $label }}</p>
                    <p class="text-xl font-bold text-gray-900">{{ $count }}</p>
                </div>
                <span class="w-2.5 h-2.5 rounded-full bg-{{ $color }}-400"></span>
            </a>
            @endforeach
        </div>

        {{-- Blocks filter + management --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4" x-data="{ adding: false }">
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Blocos</h3>
                <button @click="adding = !adding" class="text-xs text-indigo-600 hover:text-indigo-800 font-medium">
                    <span x-text="adding ? '✕' : '+ Novo'"></span>
                </button>
            </div>

            {{-- Add block form --}}
            <form x-show="adding" x-cloak method="POST" action="{{ route('blocks.store', $condo->slug) }}"
                  class="mb-3 space-y-2 pb-3 border-b border-gray-100">
                @csrf
                <input type="text" name="name" placeholder="Nome do bloco (ex: Bloco A)" required
                       class="w-full rounded-lg border border-gray-200 px-3 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-indigo-400">
                <div class="flex gap-2">
                    <input type="number" name="floors" placeholder="Andares" min="1"
                           class="flex-1 rounded-lg border border-gray-200 px-3 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-indigo-400">
                    <button type="submit" class="rounded-lg px-3 py-2 text-xs font-semibold text-white"
                            style="background: {{ $condo->primary_color }}">Criar</button>
                </div>
            </form>

            {{-- Block list --}}
            <div class="space-y-1">
                <a href="{{ request()->fullUrlWithQuery(['block_id' => '', 'status' => $status]) }}"
                   class="flex items-center justify-between px-3 py-2 rounded-lg text-sm
                          {{ !$blockId ? 'font-semibold text-gray-900 bg-gray-100' : 'text-gray-600 hover:bg-gray-50' }}">
                    <span>Todos os blocos</span>
                    <span class="text-xs text-gray-400">{{ $counts['all'] }}</span>
                </a>
                @foreach($blocks as $block)
                <div class="flex items-center justify-between px-3 py-2 rounded-lg
                            {{ $blockId == $block->id ? 'bg-gray-100' : 'hover:bg-gray-50' }}"
                     x-data="{ editing: false }">
                    <a href="{{ request()->fullUrlWithQuery(['block_id' => $block->id, 'status' => $status]) }}"
                       class="flex-1 text-sm {{ $blockId == $block->id ? 'font-semibold text-gray-900' : 'text-gray-600' }}">
                        {{ $block->name }}
                    </a>
                    <div class="flex items-center gap-1.5 ml-2">
                        <span class="text-xs text-gray-400">{{ $block->units_count }}</span>
                        <button @click="editing = !editing" class="text-gray-300 hover:text-indigo-500">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        </button>
                    </div>
                    {{-- Inline edit --}}
                    <div x-show="editing" x-cloak
                         class="absolute left-0 right-0 bg-white border border-gray-200 rounded-xl shadow-lg p-3 mt-1 z-10 mx-4">
                        <form method="POST" action="{{ route('blocks.update', [$condo->slug, $block->id]) }}" class="space-y-2">
                            @csrf @method('PATCH')
                            <input type="text" name="name" value="{{ $block->name }}" required
                                   class="w-full rounded-lg border border-gray-200 px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-indigo-400">
                            <input type="number" name="floors" value="{{ $block->floors }}" min="1"
                                   placeholder="Andares"
                                   class="w-full rounded-lg border border-gray-200 px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-indigo-400">
                            <div class="flex gap-2">
                                <button type="submit" class="flex-1 rounded-lg py-1.5 text-xs font-medium text-white bg-indigo-600">Salvar</button>
                                <button type="button" @click="editing=false" class="flex-1 rounded-lg py-1.5 text-xs text-gray-500 border">Cancelar</button>
                            </div>
                        </form>
                        @if($block->units_count === 0)
                        <form method="POST" action="{{ route('blocks.destroy', [$condo->slug, $block->id]) }}" class="mt-1">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Remover bloco {{ $block->name }}?')"
                                    class="w-full rounded-lg py-1.5 text-xs text-red-500 hover:bg-red-50">Remover bloco</button>
                        </form>
                        @endif
                    </div>
                </div>
                @endforeach

                @if($blocks->isEmpty())
                    <p class="text-xs text-gray-400 px-3 py-2">Nenhum bloco cadastrado.</p>
                @endif
            </div>
        </div>
    </div>

    {{-- Right: units grid --}}
    <div class="xl:col-span-3">
        @if($units->isEmpty())
            <div class="bg-white rounded-xl border border-gray-100 p-16 text-center">
                <div class="text-5xl mb-3">🏢</div>
                <p class="text-gray-400 text-sm">Nenhuma unidade encontrada.</p>
                <a href="{{ route('units.create', $condo->slug) }}"
                   class="mt-3 inline-block text-sm text-indigo-600 hover:underline">
                    Cadastrar primeira unidade →
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($units as $unit)
                <a href="{{ route('units.show', [$condo->slug, $unit->id]) }}"
                   class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 hover:shadow-md hover:-translate-y-0.5 transition-all block">

                    <div class="flex items-start justify-between gap-2 mb-3">
                        <div class="flex items-center gap-2">
                            <div class="h-10 w-10 rounded-xl flex items-center justify-center text-white text-sm font-bold"
                                 style="background: {{ $condo->primary_color }}">
                                {{ substr($unit->number, 0, 3) }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900 text-sm">
                                    {{ $unit->block ? $unit->block->name . ' ' : '' }}{{ $unit->number }}
                                </p>
                                <p class="text-xs text-gray-400">{{ $unit->typeLabel() }}{{ $unit->floor ? ' · ' . $unit->floor . 'º' : '' }}</p>
                            </div>
                        </div>
                        <span class="text-xs px-2 py-0.5 rounded-full font-medium shrink-0
                            bg-{{ $unit->statusColor() }}-100 text-{{ $unit->statusColor() }}-700">
                            {{ $unit->statusLabel() }}
                        </span>
                    </div>

                    <div class="border-t border-gray-50 pt-3 space-y-1.5">
                        @if($unit->owner)
                            <div class="flex items-center gap-1.5 text-xs text-gray-600">
                                <span class="text-gray-400">Prop.</span>
                                <span class="font-medium truncate">{{ $unit->owner->name }}</span>
                            </div>
                        @endif
                        @if($unit->tenant)
                            <div class="flex items-center gap-1.5 text-xs text-gray-600">
                                <span class="text-gray-400">Inq.</span>
                                <span class="font-medium truncate">{{ $unit->tenant->name }}</span>
                            </div>
                        @endif
                        @if(!$unit->owner && !$unit->tenant)
                            <p class="text-xs text-gray-400">Sem moradores</p>
                        @endif
                        @if($unit->area_sqm)
                            <p class="text-xs text-gray-400">{{ $unit->area_sqm }} m²</p>
                        @endif
                    </div>
                </a>
                @endforeach
            </div>
        @endif
    </div>
</div>

@endsection
