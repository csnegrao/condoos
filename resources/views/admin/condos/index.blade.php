@extends('layouts.admin')
@section('title', 'Condomínios')
@section('page-title', 'Condomínios')

@section('content')

{{-- Toolbar --}}
<div class="flex flex-col sm:flex-row gap-3 mb-6">
    <form method="GET" class="flex gap-2 flex-1">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar por nome ou slug..."
               class="flex-1 rounded-lg bg-slate-900 border border-slate-700 px-3 py-2 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
        <select name="status"
                class="rounded-lg bg-slate-900 border border-slate-700 px-3 py-2 text-sm text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
            <option value="">Todos</option>
            <option value="active"   {{ request('status') === 'active'   ? 'selected' : '' }}>Ativos</option>
            <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Inativos</option>
        </select>
        <button type="submit" class="px-4 py-2 rounded-lg bg-slate-700 hover:bg-slate-600 text-sm text-white transition-colors">Buscar</button>
    </form>
    <a href="{{ route('admin.condos.create') }}"
       class="flex items-center gap-2 px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-sm font-semibold text-white transition-colors whitespace-nowrap">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
        </svg>
        Novo condomínio
    </a>
</div>

{{-- Table --}}
<div class="bg-slate-900 rounded-xl border border-slate-800 overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-slate-800">
                <th class="text-left px-5 py-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Condomínio</th>
                <th class="text-center px-4 py-3 text-xs font-semibold text-slate-400 uppercase tracking-wider hidden md:table-cell">Usuários</th>
                <th class="text-center px-4 py-3 text-xs font-semibold text-slate-400 uppercase tracking-wider hidden md:table-cell">Unidades</th>
                <th class="text-center px-4 py-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Status</th>
                <th class="text-right px-5 py-3 text-xs font-semibold text-slate-400 uppercase tracking-wider">Ações</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-800">
            @forelse($condos as $condo)
            <tr class="hover:bg-slate-800/50 transition-colors">
                <td class="px-5 py-3.5">
                    <div class="flex items-center gap-3">
                        <div class="h-9 w-9 rounded-xl flex items-center justify-center text-white text-xs font-bold shrink-0"
                             style="background: {{ $condo->primary_color ?? '#4F46E5' }}">
                            {{ strtoupper(substr($condo->name, 0, 2)) }}
                        </div>
                        <div>
                            <p class="font-medium text-white">{{ $condo->name }}</p>
                            <p class="text-xs text-slate-500">
                                /{{ $condo->slug }}
                                @if($condo->city) · {{ $condo->city }}/{{ $condo->state }} @endif
                            </p>
                        </div>
                    </div>
                </td>
                <td class="px-4 py-3.5 text-center text-slate-300 hidden md:table-cell">{{ $condo->users_count }}</td>
                <td class="px-4 py-3.5 text-center text-slate-300 hidden md:table-cell">{{ $condo->units_count }}</td>
                <td class="px-4 py-3.5 text-center">
                    <span class="text-xs px-2 py-0.5 rounded-full font-medium
                        {{ $condo->is_active ? 'bg-green-500/10 text-green-400 border border-green-500/20' : 'bg-red-500/10 text-red-400 border border-red-500/20' }}">
                        {{ $condo->is_active ? 'Ativo' : 'Inativo' }}
                    </span>
                </td>
                <td class="px-5 py-3.5 text-right">
                    <a href="{{ route('admin.condos.show', $condo->id) }}"
                       class="text-xs px-3 py-1.5 rounded-lg border border-slate-700 text-slate-300 hover:bg-slate-700 transition-colors">
                        Ver
                    </a>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-5 py-12 text-center text-slate-500 text-sm">
                    Nenhum condomínio encontrado.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    @if($condos->hasPages())
    <div class="px-5 py-4 border-t border-slate-800">
        {{ $condos->links() }}
    </div>
    @endif
</div>

@endsection
