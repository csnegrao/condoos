@extends('layouts.app')
@section('title', 'Áreas Comuns')
@section('page-title', 'Áreas Comuns')

@section('header-actions')
    @if(auth()->user()->isAdmin() || auth()->user()->isManager())
    <button x-data @click="$dispatch('open-area-form')"
            class="rounded-lg px-4 py-2 text-sm font-semibold text-white"
            style="background: {{ $condo->primary_color }}">
        + Nova área
    </button>
    @endif
@endsection

@section('content')

<div x-data="{
    open: false,
    editId: null,
    form: {
        name: '', icon: '🏠', description: '', capacity: 0,
        max_hours: 4, open_time: '08:00', close_time: '22:00',
        available_days: [0,1,2,3,4,5,6], fee: 0,
        requires_approval: true, is_active: true, rules: ''
    }
}" @open-area-form.window="open = true; editId = null; form = {
    name: '', icon: '🏠', description: '', capacity: 0,
    max_hours: 4, open_time: '08:00', close_time: '22:00',
    available_days: [0,1,2,3,4,5,6], fee: 0,
    requires_approval: true, is_active: true, rules: ''
}">

@if($areas->isEmpty())
<div class="bg-white rounded-xl border border-gray-100 p-16 text-center">
    <div class="text-6xl mb-4">🏊</div>
    <h3 class="text-lg font-semibold text-gray-700 mb-2">Nenhuma área cadastrada</h3>
    <p class="text-sm text-gray-400 mb-4">Cadastre as áreas de uso comum do condomínio:<br>salão de festas, piscina, academia, churrasqueira...</p>
    @if(auth()->user()->isAdmin() || auth()->user()->isManager())
    <button x-data @click="$dispatch('open-area-form')"
            class="rounded-lg px-5 py-2.5 text-sm font-semibold text-white"
            style="background: {{ $condo->primary_color }}">
        Cadastrar primeira área
    </button>
    @endif
</div>
@else

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
    @foreach($areas as $area)
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden
                {{ !$area->is_active ? 'opacity-60' : '' }}">

        {{-- Header --}}
        <div class="h-2 w-full" style="background: {{ $condo->primary_color }}"></div>

        <div class="p-5">
            <div class="flex items-start justify-between gap-3 mb-4">
                <div class="flex items-center gap-3">
                    <div class="text-3xl">{{ $area->icon }}</div>
                    <div>
                        <h3 class="font-semibold text-gray-900">{{ $area->name }}</h3>
                        @if(!$area->is_active)
                            <span class="text-xs text-gray-400">Desativada</span>
                        @elseif($area->pending_count > 0)
                            <span class="text-xs text-amber-600 font-medium">{{ $area->pending_count }} pendente(s)</span>
                        @else
                            <span class="text-xs text-green-600">Disponível</span>
                        @endif
                    </div>
                </div>
                @if(auth()->user()->isAdmin() || auth()->user()->isManager())
                <button @click="open = true; editId = {{ $area->id }}; form = {
                        name: '{{ addslashes($area->name) }}',
                        icon: '{{ $area->icon }}',
                        description: '{{ addslashes($area->description ?? '') }}',
                        capacity: {{ $area->capacity }},
                        max_hours: {{ $area->max_hours }},
                        open_time: '{{ $area->open_time }}',
                        close_time: '{{ $area->close_time }}',
                        available_days: {{ json_encode($area->available_days ?? [0,1,2,3,4,5,6]) }},
                        fee: {{ $area->fee }},
                        requires_approval: {{ $area->requires_approval ? 'true' : 'false' }},
                        is_active: {{ $area->is_active ? 'true' : 'false' }},
                        rules: '{{ addslashes($area->rules ?? '') }}'
                    }"
                    class="text-gray-300 hover:text-indigo-500 transition-colors shrink-0">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </button>
                @endif
            </div>

            @if($area->description)
                <p class="text-xs text-gray-500 mb-3 leading-relaxed">{{ $area->description }}</p>
            @endif

            <div class="grid grid-cols-2 gap-2 text-xs mb-4">
                <div class="bg-gray-50 rounded-lg p-2">
                    <p class="text-gray-400">Horário</p>
                    <p class="font-medium text-gray-700">{{ $area->open_time }} – {{ $area->close_time }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-2">
                    <p class="text-gray-400">Máx. por reserva</p>
                    <p class="font-medium text-gray-700">{{ $area->max_hours }}h</p>
                </div>
                @if($area->capacity > 0)
                <div class="bg-gray-50 rounded-lg p-2">
                    <p class="text-gray-400">Capacidade</p>
                    <p class="font-medium text-gray-700">{{ $area->capacity }} pessoas</p>
                </div>
                @endif
                @if($area->fee > 0)
                <div class="bg-gray-50 rounded-lg p-2">
                    <p class="text-gray-400">Taxa</p>
                    <p class="font-medium text-gray-700">R$ {{ number_format($area->fee, 2, ',', '.') }}</p>
                </div>
                @endif
            </div>

            <div class="flex items-center justify-between border-t border-gray-50 pt-3">
                <div class="flex flex-wrap gap-1">
                    @foreach(['D','S','T','Q','Q','S','S'] as $i => $d)
                        @php $avail = in_array($i, $area->available_days ?? range(0,6)); @endphp
                        <span class="w-6 h-6 rounded-full text-xs flex items-center justify-center font-medium
                            {{ $avail ? 'text-white' : 'bg-gray-100 text-gray-300' }}"
                            style="{{ $avail ? 'background: '.$condo->primary_color : '' }}">
                            {{ $d }}
                        </span>
                    @endforeach
                </div>
                <div class="flex items-center gap-1.5">
                    @if($area->requires_approval)
                        <span class="text-xs text-amber-600 bg-amber-50 px-2 py-0.5 rounded-full">Com aprovação</span>
                    @else
                        <span class="text-xs text-green-600 bg-green-50 px-2 py-0.5 rounded-full">Automática</span>
                    @endif
                </div>
            </div>

            <div class="mt-3">
                <a href="{{ route('reservations.index', [$condo->slug, 'area_id' => $area->id]) }}"
                   class="block w-full text-center rounded-lg py-2 text-xs font-semibold border border-gray-200 text-gray-600 hover:bg-gray-50 transition-colors">
                    Ver reservas →
                </a>
            </div>
        </div>
    </div>
    @endforeach
</div>

@endif

{{-- Slide-over form --}}
<div x-show="open" x-cloak class="fixed inset-0 z-50 flex justify-end">
    <div class="absolute inset-0 bg-black/20" @click="open = false"></div>
    <div class="relative w-full max-w-md bg-white shadow-2xl flex flex-col h-full overflow-y-auto">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-base font-semibold text-gray-900" x-text="editId ? 'Editar área' : 'Nova área'"></h2>
            <button @click="open = false" class="text-gray-400 hover:text-gray-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="p-6 flex-1 overflow-y-auto">

            {{-- Create form --}}
            <form x-show="!editId" method="POST" action="{{ route('areas.store', $condo->slug) }}" class="space-y-4">
                @csrf
                @include('app.areas._form')
                <div class="pt-2">
                    <button type="submit" class="w-full rounded-lg py-2.5 text-sm font-semibold text-white"
                            style="background: {{ $condo->primary_color }}">
                        Cadastrar área
                    </button>
                </div>
            </form>

            {{-- Edit forms --}}
            @foreach($areas as $area)
            <form x-show="editId === {{ $area->id }}" x-cloak
                  method="POST" action="{{ route('areas.update', [$condo->slug, $area->id]) }}"
                  class="space-y-4">
                @csrf @method('PATCH')
                @include('app.areas._form')
                <div class="flex gap-2 pt-2">
                    <button type="submit" class="flex-1 rounded-lg py-2.5 text-sm font-semibold text-white"
                            style="background: {{ $condo->primary_color }}">
                        Salvar alterações
                    </button>
                </div>
            </form>

            <div x-show="editId === {{ $area->id }}" x-cloak class="pt-3">
                <form method="POST" action="{{ route('areas.destroy', [$condo->slug, $area->id]) }}"
                      onsubmit="return confirm('Remover área {{ $area->name }}?')">
                    @csrf @method('DELETE')
                    <button type="submit"
                            class="w-full rounded-lg py-2 text-xs text-red-500 hover:bg-red-50 border border-red-100">
                        Remover área
                    </button>
                </form>
            </div>
            @endforeach
        </div>
    </div>
</div>

</div>{{-- x-data --}}

@if(session('success'))
<div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
     class="fixed bottom-5 right-5 z-50 bg-green-600 text-white text-sm px-5 py-3 rounded-xl shadow-lg">
    {{ session('success') }}
</div>
@endif
@if(session('error'))
<div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
     class="fixed bottom-5 right-5 z-50 bg-red-600 text-white text-sm px-5 py-3 rounded-xl shadow-lg">
    {{ session('error') }}
</div>
@endif

@endsection
