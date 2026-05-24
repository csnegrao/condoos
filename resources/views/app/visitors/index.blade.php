@extends('layouts.app')
@section('title', 'Portaria')
@section('page-title', 'Portaria — Controle de Visitantes')

@section('header-actions')
    <button x-data @click="$dispatch('open-visitor-form')"
            class="rounded-lg px-4 py-2 text-sm font-semibold text-white"
            style="background: {{ $condo->primary_color }}">
        + Registrar entrada
    </button>
@endsection

@section('content')

<div x-data="{ openForm: false }"
     @open-visitor-form.window="openForm = true">

{{-- KPIs --}}
<div class="grid grid-cols-2 lg:grid-cols-3 gap-4 mb-5">
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-2">Dentro agora</p>
        <p class="text-2xl font-bold text-indigo-600">{{ $insideCount }}</p>
        <p class="text-xs text-gray-400 mt-1">visitante(s) no condomínio</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-2">Entradas hoje</p>
        <p class="text-2xl font-bold text-gray-900">{{ $todayTotal }}</p>
        <p class="text-xs text-gray-400 mt-1">{{ now()->format('d/m/Y') }}</p>
    </div>
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 col-span-2 lg:col-span-1">
        <p class="text-xs font-medium text-gray-500 uppercase tracking-wider mb-2">Buscar</p>
        <form method="GET" class="flex gap-2">
            <input type="date" name="date" value="{{ $date }}"
                   class="flex-1 rounded-lg border border-gray-200 px-2 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-indigo-400">
            <input type="text" name="search" value="{{ $search }}" placeholder="Nome / Doc / Placa"
                   class="flex-1 rounded-lg border border-gray-200 px-2 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-indigo-400">
            <button type="submit" class="rounded-lg px-3 py-2 text-xs font-medium text-white"
                    style="background: {{ $condo->primary_color }}">Buscar</button>
        </form>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- Visitors inside now --}}
    <div>
        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Dentro agora</h3>

        @if($inside->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 p-8 text-center">
            <div class="text-4xl mb-2">🏢</div>
            <p class="text-sm text-gray-400">Nenhum visitante no condomínio.</p>
        </div>
        @else
        <div class="space-y-2">
            @foreach($inside as $v)
            <div class="bg-white rounded-xl border border-green-200 shadow-sm p-4">
                <div class="flex items-start justify-between gap-2">
                    <div>
                        <p class="font-semibold text-gray-900 text-sm">{{ $v->name }}</p>
                        <p class="text-xs text-gray-500">
                            {{ $v->unit?->shortName() }}
                            @if($v->document) · {{ $v->document }} @endif
                        </p>
                        @if($v->vehicle_plate)
                        <p class="text-xs text-gray-400">🚗 {{ $v->vehicle_plate }}</p>
                        @endif
                        @if($v->reason)
                        <p class="text-xs text-gray-400">{{ $v->reason }}</p>
                        @endif
                        <p class="text-xs text-green-600 mt-1">
                            Entrou {{ $v->entered_at->format('H:i') }} · há {{ $v->duration() }}
                        </p>
                    </div>
                    <form method="POST" action="{{ route('visitors.checkout', [$condo->slug, $v->id]) }}">
                        @csrf
                        <button class="text-xs px-2.5 py-1.5 rounded-lg bg-red-50 text-red-600 border border-red-100 hover:bg-red-100 font-medium whitespace-nowrap">
                            Registrar saída
                        </button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- History --}}
    <div class="lg:col-span-2">
        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">
            Histórico de {{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}
            @if($search)(busca: "{{ $search }}")@endif
        </h3>

        @if($history->isEmpty())
        <div class="bg-white rounded-xl border border-gray-100 p-12 text-center">
            <div class="text-4xl mb-2">📋</div>
            <p class="text-sm text-gray-400">Nenhum registro para este período.</p>
        </div>
        @else
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-100">
                    <tr>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Visitante</th>
                        <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden sm:table-cell">Unidade</th>
                        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Entrada</th>
                        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Saída</th>
                        <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden md:table-cell">Duração</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50">
                    @foreach($history as $v)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-900 text-sm">{{ $v->name }}</p>
                            <p class="text-xs text-gray-400">
                                @if($v->document) {{ $v->document }} @endif
                                @if($v->vehicle_plate) · 🚗 {{ $v->vehicle_plate }} @endif
                            </p>
                            @if($v->reason)
                            <p class="text-xs text-gray-400 italic">{{ $v->reason }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3 hidden sm:table-cell">
                            <p class="text-sm text-gray-700">{{ $v->unit?->shortName() }}</p>
                        </td>
                        <td class="px-4 py-3 text-center">
                            <p class="text-sm font-medium text-gray-900">{{ $v->entered_at->format('H:i') }}</p>
                            <p class="text-xs text-gray-400">{{ $v->registrar?->name }}</p>
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($v->left_at)
                                <p class="text-sm text-gray-700">{{ $v->left_at->format('H:i') }}</p>
                            @else
                                <span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700 font-medium">Dentro</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center hidden md:table-cell">
                            <p class="text-xs text-gray-500">{{ $v->duration() }}</p>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

</div>

{{-- Entry form slide-over --}}
<div x-show="openForm" x-cloak class="fixed inset-0 z-50 flex justify-end">
    <div class="absolute inset-0 bg-black/20" @click="openForm = false"></div>
    <div class="relative w-full max-w-md bg-white shadow-2xl flex flex-col h-full">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-base font-semibold text-gray-900">Registrar Entrada de Visitante</h2>
            <button @click="openForm = false" class="text-gray-400 hover:text-gray-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="p-6 flex-1 overflow-y-auto">
            <form method="POST" action="{{ route('visitors.store', $condo->slug) }}" class="space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Unidade visitada</label>
                    <select name="unit_id" required
                            class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        <option value="">Selecione a unidade...</option>
                        @foreach($units->groupBy(fn($u) => $u->block?->name ?? 'Sem bloco') as $blockName => $blockUnits)
                        <optgroup label="{{ $blockName }}">
                            @foreach($blockUnits as $unit)
                            <option value="{{ $unit->id }}">{{ $unit->shortName() }}
                                @if($unit->owner) — {{ $unit->owner->name }} @endif
                            </option>
                            @endforeach
                        </optgroup>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nome do visitante</label>
                    <input type="text" name="name" required maxlength="100"
                           placeholder="Nome completo"
                           class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Documento <span class="text-gray-400">(opcional)</span></label>
                        <input type="text" name="document" maxlength="20" placeholder="CPF / RG"
                               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Placa <span class="text-gray-400">(opcional)</span></label>
                        <input type="text" name="vehicle_plate" maxlength="10" placeholder="ABC-1234"
                               style="text-transform: uppercase"
                               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Motivo da visita <span class="text-gray-400">(opcional)</span></label>
                    <input type="text" name="reason" maxlength="200"
                           placeholder="Ex: Visita familiar, Prestador de serviço..."
                           class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Observações <span class="text-gray-400">(opcional)</span></label>
                    <textarea name="notes" rows="2" maxlength="300"
                              class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-indigo-400"></textarea>
                </div>

                <div class="bg-indigo-50 rounded-lg p-3 text-xs text-indigo-700">
                    ⏱️ A entrada será registrada com o horário atual: <strong>{{ now()->format('H:i') }}</strong>
                </div>

                <button type="submit" class="w-full rounded-lg py-2.5 text-sm font-semibold text-white"
                        style="background: {{ $condo->primary_color }}">
                    Registrar entrada
                </button>
            </form>
        </div>
    </div>
</div>

</div>

@if(session('success'))
<div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
     class="fixed bottom-5 right-5 z-50 bg-green-600 text-white text-sm px-5 py-3 rounded-xl shadow-lg">
    {{ session('success') }}
</div>
@endif

@endsection
