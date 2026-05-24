@extends('layouts.admin')
@section('title', $condo->name)
@section('page-title', $condo->name)

@section('content')

<div class="flex items-center gap-2 text-sm text-slate-400 mb-6">
    <a href="{{ route('admin.condos.index') }}" class="hover:text-white transition-colors">Condomínios</a>
    <span>›</span>
    <span class="text-white">{{ $condo->name }}</span>
</div>

<div class="grid lg:grid-cols-3 gap-6">

    {{-- Left --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- Info card --}}
        <div class="bg-slate-900 rounded-xl border border-slate-800 p-6">
            <div class="flex items-start justify-between mb-5">
                <div class="flex items-center gap-4">
                    <div class="h-14 w-14 rounded-2xl flex items-center justify-center text-white text-lg font-bold shrink-0"
                         style="background: {{ $condo->primary_color ?? '#4F46E5' }}">
                        {{ strtoupper(substr($condo->name, 0, 2)) }}
                    </div>
                    <div>
                        <h2 class="text-lg font-bold text-white">{{ $condo->name }}</h2>
                        <p class="text-sm text-slate-400">/{{ $condo->slug }}</p>
                        @if($condo->city)
                        <p class="text-xs text-slate-500 mt-0.5">{{ $condo->city }}/{{ $condo->state }}</p>
                        @endif
                    </div>
                </div>
                <span class="text-xs px-2.5 py-1 rounded-full font-medium
                    {{ $condo->is_active ? 'bg-green-500/10 text-green-400 border border-green-500/20' : 'bg-red-500/10 text-red-400 border border-red-500/20' }}">
                    {{ $condo->is_active ? 'Ativo' : 'Inativo' }}
                </span>
            </div>

            <div class="grid grid-cols-3 gap-4">
                <div class="bg-slate-800 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-white">{{ $condo->users_count }}</p>
                    <p class="text-xs text-slate-400 mt-1">Usuários</p>
                </div>
                <div class="bg-slate-800 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-white">{{ $condo->units_count }}</p>
                    <p class="text-xs text-slate-400 mt-1">Unidades</p>
                </div>
                <div class="bg-slate-800 rounded-xl p-4 text-center">
                    <p class="text-2xl font-bold text-white">{{ $condo->created_at->format('m/Y') }}</p>
                    <p class="text-xs text-slate-400 mt-1">Criado em</p>
                </div>
            </div>
        </div>

        {{-- Financial --}}
        <div class="bg-slate-900 rounded-xl border border-slate-800 p-6">
            <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-4">Financeiro</h3>
            <div class="grid grid-cols-3 gap-4">
                <div>
                    <p class="text-xs text-slate-500 mb-1">Arrecadado</p>
                    <p class="text-lg font-bold text-green-400">R$ {{ number_format($financials['paid'], 2, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500 mb-1">Em aberto</p>
                    <p class="text-lg font-bold text-amber-400">R$ {{ number_format($financials['pending'], 2, ',', '.') }}</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500 mb-1">Em atraso</p>
                    <p class="text-lg font-bold {{ $financials['overdue'] > 0 ? 'text-red-400' : 'text-slate-400' }}">
                        R$ {{ number_format($financials['overdue'], 2, ',', '.') }}
                    </p>
                </div>
            </div>
        </div>

        {{-- Users --}}
        <div class="bg-slate-900 rounded-xl border border-slate-800 overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-800">
                <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Usuários</h3>
            </div>
            <div class="divide-y divide-slate-800">
                @forelse($users as $user)
                <div class="flex items-center justify-between px-5 py-3">
                    <div class="flex items-center gap-3">
                        <div class="h-8 w-8 rounded-full bg-slate-700 flex items-center justify-center text-xs font-bold text-white shrink-0">
                            {{ $user->initials() }}
                        </div>
                        <div>
                            <p class="text-sm font-medium text-white">{{ $user->name }}</p>
                            <p class="text-xs text-slate-500">{{ $user->email }}</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <span class="text-xs text-slate-400">{{ $user->roleLabel() }}</span>
                        <span class="h-1.5 w-1.5 rounded-full {{ $user->is_active ? 'bg-green-400' : 'bg-slate-600' }}"></span>
                    </div>
                </div>
                @empty
                <div class="px-5 py-6 text-center text-sm text-slate-500">Nenhum usuário.</div>
                @endforelse
            </div>
        </div>

    </div>

    {{-- Right: Actions --}}
    <div class="space-y-4">
        <div class="bg-slate-900 rounded-xl border border-slate-800 p-5">
            <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-4">Ações</h3>
            <div class="space-y-2">
                {{-- Access as admin --}}
                <form method="POST" action="{{ route('admin.condos.access', $condo->id) }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-3 rounded-lg bg-indigo-600 hover:bg-indigo-700 transition-colors text-sm font-semibold text-white">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                        Acessar como Síndico
                    </button>
                </form>

                {{-- Open in new tab --}}
                <a href="{{ url('/' . $condo->slug . '/login') }}" target="_blank"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg border border-slate-700 hover:bg-slate-800 transition-colors text-sm text-slate-300">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                    </svg>
                    Abrir login do condo
                </a>

                {{-- Toggle status --}}
                <form method="POST" action="{{ route('admin.condos.toggle', $condo->id) }}">
                    @csrf @method('PATCH')
                    <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-3 rounded-lg border transition-colors text-sm
                                   {{ $condo->is_active
                                       ? 'border-red-500/30 text-red-400 hover:bg-red-500/10'
                                       : 'border-green-500/30 text-green-400 hover:bg-green-500/10' }}">
                        <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $condo->is_active ? 'M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636' : 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z' }}"/>
                        </svg>
                        {{ $condo->is_active ? 'Desativar condomínio' : 'Ativar condomínio' }}
                    </button>
                </form>
            </div>
        </div>

        <div class="bg-slate-900 rounded-xl border border-slate-800 p-5">
            <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-3">Info técnica</h3>
            <div class="space-y-2 text-xs">
                <div class="flex justify-between">
                    <span class="text-slate-500">ID</span>
                    <span class="text-slate-300 font-mono">{{ $condo->id }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Slug</span>
                    <span class="text-slate-300 font-mono">{{ $condo->slug }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Cor</span>
                    <div class="flex items-center gap-1.5">
                        <div class="h-3 w-3 rounded" style="background:{{ $condo->primary_color ?? '#4F46E5' }}"></div>
                        <span class="text-slate-300 font-mono">{{ $condo->primary_color ?? '#4F46E5' }}</span>
                    </div>
                </div>
                <div class="flex justify-between">
                    <span class="text-slate-500">Criado</span>
                    <span class="text-slate-300">{{ $condo->created_at->format('d/m/Y') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
