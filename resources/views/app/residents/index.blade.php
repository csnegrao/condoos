@extends('layouts.app')
@section('title', 'Moradores')
@section('page-title', 'Moradores')

@section('header-actions')
    <a href="{{ route('residents.create', $condo->slug) }}"
       class="rounded-lg px-4 py-2 text-sm font-semibold text-white"
       style="background: {{ $condo->primary_color }}">
        + Novo morador
    </a>
@endsection

@section('content')

{{-- Search + stats --}}
<div class="flex flex-wrap items-center gap-3 mb-5">
    <form method="GET" action="{{ route('residents.index', $condo->slug) }}" class="flex-1 min-w-64">
        <input type="text" name="search" value="{{ $search }}"
               placeholder="Buscar por nome, e-mail ou CPF..."
               class="w-full rounded-lg border border-gray-200 px-4 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-400 bg-white">
    </form>
    <div class="flex gap-3 text-sm text-gray-500">
        <span><strong class="text-gray-900">{{ $active }}</strong> ativos</span>
        @if($inactive > 0)
            <span><strong class="text-gray-500">{{ $inactive }}</strong> inativos</span>
        @endif
    </div>
</div>

@if($residents->isEmpty())
    <div class="bg-white rounded-xl border border-gray-100 p-16 text-center">
        <div class="text-5xl mb-3">👥</div>
        <p class="text-gray-400 text-sm">
            {{ $search ? 'Nenhum morador encontrado para esta busca.' : 'Nenhum morador cadastrado.' }}
        </p>
        @if(!$search)
            <a href="{{ route('residents.create', $condo->slug) }}"
               class="mt-3 inline-block text-sm text-indigo-600 hover:underline">
                Cadastrar primeiro morador →
            </a>
        @endif
    </div>
@else
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3 text-xs font-medium text-gray-500">Morador</th>
                    <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 hidden sm:table-cell">Unidade</th>
                    <th class="text-left px-5 py-3 text-xs font-medium text-gray-500 hidden md:table-cell">Contato</th>
                    <th class="text-center px-5 py-3 text-xs font-medium text-gray-500">Status</th>
                    <th class="text-center px-5 py-3 text-xs font-medium text-gray-500">Ação</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($residents as $r)
                <tr class="hover:bg-gray-50 {{ !$r->is_active ? 'opacity-60' : '' }}">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-3">
                            <div class="h-8 w-8 rounded-full flex items-center justify-center text-white text-xs font-bold shrink-0"
                                 style="background: {{ $r->is_active ? $condo->primary_color : '#9ca3af' }}">
                                {{ $r->initials() }}
                            </div>
                            <div>
                                <p class="font-medium text-gray-900">{{ $r->name }}</p>
                                <p class="text-xs text-gray-400">{{ $r->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3 text-gray-600 hidden sm:table-cell">
                        @if($r->unit)
                            <a href="{{ route('units.show', [$condo->slug, $r->unit->id]) }}"
                               class="hover:text-indigo-600 font-medium">
                                {{ $r->unit->shortName() }}
                            </a>
                            @if($r->unit->owner_id === $r->id)
                                <span class="text-xs text-gray-400 ml-1">(prop.)</span>
                            @else
                                <span class="text-xs text-gray-400 ml-1">(inq.)</span>
                            @endif
                        @else
                            <span class="text-gray-400">—</span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-gray-500 hidden md:table-cell">
                        {{ $r->phone ?? '—' }}
                    </td>
                    <td class="px-5 py-3 text-center">
                        <span class="text-xs px-2 py-0.5 rounded-full font-medium
                            {{ $r->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ $r->is_active ? 'Ativo' : 'Inativo' }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-center">
                        <a href="{{ route('residents.show', [$condo->slug, $r->id]) }}"
                           class="text-xs font-medium text-indigo-600 hover:text-indigo-800">Ver</a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endif

@endsection
