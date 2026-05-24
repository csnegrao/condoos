@extends('layouts.app')
@section('title', 'Reservas')
@section('page-title', 'Reservas de Áreas Comuns')

@section('header-actions')
    @if($areas->isNotEmpty())
    <button x-data @click="$dispatch('open-reservation-form')"
            class="rounded-lg px-4 py-2 text-sm font-semibold text-white"
            style="background: {{ $condo->primary_color }}">
        + Solicitar reserva
    </button>
    @endif
@endsection

@section('content')

@php
$user = auth()->user();
$isManager = $user->isAdmin() || $user->isManager();
$monthStart = \Carbon\Carbon::create($year, $month, 1);
$daysInMonth = $monthStart->daysInMonth;
$startDow = $monthStart->dayOfWeek; // 0=Sun
@endphp

<div x-data="{
    openForm: false,
    rejectModal: null,
    form: { area_id: '', unit_id: '', date: '', start_time: '', end_time: '', notes: '' },
    slots: null,
    loadingSlots: false,
    async fetchSlots() {
        if (!this.form.area_id || !this.form.date) { this.slots = null; return; }
        this.loadingSlots = true;
        const res = await fetch(`{{ url($condo->slug.'/reservations/slots') }}?area_id=${this.form.area_id}&date=${this.form.date}`);
        this.slots = await res.json();
        this.loadingSlots = false;
    }
}" @open-reservation-form.window="openForm = true; form = { area_id: '', unit_id: '{{ $units->first()?->id ?? '' }}', date: '', start_time: '', end_time: '', notes: '' }; slots = null;">

{{-- Top bar: filter + month nav --}}
<div class="flex flex-wrap items-center gap-3 mb-5">
    {{-- Month nav --}}
    <div class="flex items-center gap-1">
        <a href="{{ request()->fullUrlWithQuery(['month' => $month == 1 ? 12 : $month-1, 'year' => $month == 1 ? $year-1 : $year]) }}"
           class="p-2 rounded-lg hover:bg-gray-100 text-gray-500">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <span class="text-sm font-semibold text-gray-900 w-36 text-center">
            {{ $monthStart->translatedFormat('F Y') }}
        </span>
        <a href="{{ request()->fullUrlWithQuery(['month' => $month == 12 ? 1 : $month+1, 'year' => $month == 12 ? $year+1 : $year]) }}"
           class="p-2 rounded-lg hover:bg-gray-100 text-gray-500">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>

    {{-- Status filter --}}
    <div class="flex gap-1">
        @foreach(['all' => 'Todas', 'pending' => 'Pendentes', 'approved' => 'Aprovadas', 'rejected' => 'Recusadas'] as $val => $lbl)
        <a href="{{ request()->fullUrlWithQuery(['status' => $val]) }}"
           class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors
                  {{ $status === $val ? 'text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}"
           style="{{ $status === $val ? 'background: '.$condo->primary_color : '' }}">
            {{ $lbl }}
            @if($val === 'pending' && $pendingCount > 0)
                <span class="ml-1 bg-white/30 px-1 rounded-full">{{ $pendingCount }}</span>
            @endif
        </a>
        @endforeach
    </div>
</div>

@if($areas->isEmpty())
<div class="bg-white rounded-xl border border-gray-100 p-16 text-center">
    <div class="text-5xl mb-3">🏠</div>
    <p class="text-gray-500 font-medium mb-1">Nenhuma área cadastrada</p>
    <p class="text-sm text-gray-400">Cadastre as áreas comuns antes de gerenciar reservas.</p>
    @if($isManager)
    <a href="{{ route('areas.index', $condo->slug) }}"
       class="mt-4 inline-block text-sm text-indigo-600 hover:underline">
        Ir para Áreas Comuns →
    </a>
    @endif
</div>
@else

<div class="grid grid-cols-1 xl:grid-cols-3 gap-5">

    {{-- Calendar --}}
    <div class="xl:col-span-2">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            {{-- Day headers --}}
            <div class="grid grid-cols-7 border-b border-gray-100">
                @foreach(['Dom','Seg','Ter','Qua','Qui','Sex','Sáb'] as $d)
                <div class="py-2 text-center text-xs font-semibold text-gray-400">{{ $d }}</div>
                @endforeach
            </div>

            {{-- Calendar grid --}}
            <div class="grid grid-cols-7">
                {{-- Empty cells before month start --}}
                @for($i = 0; $i < $startDow; $i++)
                    <div class="min-h-[80px] border-r border-b border-gray-50 bg-gray-50/50"></div>
                @endfor

                @for($day = 1; $day <= $daysInMonth; $day++)
                    @php
                        $dateStr = sprintf('%d-%02d-%02d', $year, $month, $day);
                        $dayReservations = $byDay[$dateStr] ?? collect();
                        $isToday = $dateStr === now()->toDateString();
                        $isPast  = $dateStr < now()->toDateString();
                        $col = ($startDow + $day - 1) % 7;
                    @endphp
                    <div class="min-h-[80px] border-r border-b border-gray-50 p-1.5
                                {{ $isPast ? 'bg-gray-50/40' : '' }}
                                {{ $col === 6 ? 'border-r-0' : '' }}">
                        <div class="flex items-center justify-between mb-1">
                            <span class="text-xs font-semibold w-6 h-6 flex items-center justify-center rounded-full
                                {{ $isToday ? 'text-white' : ($isPast ? 'text-gray-300' : 'text-gray-600') }}"
                                style="{{ $isToday ? 'background: '.$condo->primary_color : '' }}">
                                {{ $day }}
                            </span>
                        </div>
                        @foreach($dayReservations->take(3) as $res)
                            <div class="mb-0.5 px-1 py-0.5 rounded text-xs leading-tight truncate
                                bg-{{ $res->statusColor() }}-100 text-{{ $res->statusColor() }}-800">
                                {{ $res->area?->icon }} {{ $res->start_time }} {{ $res->unit?->number }}
                            </div>
                        @endforeach
                        @if($dayReservations->count() > 3)
                            <p class="text-xs text-gray-400 px-1">+{{ $dayReservations->count() - 3 }}</p>
                        @endif
                    </div>
                @endfor

                {{-- Fill remaining cells --}}
                @php $used = $startDow + $daysInMonth; $remaining = $used % 7 === 0 ? 0 : 7 - ($used % 7); @endphp
                @for($i = 0; $i < $remaining; $i++)
                    <div class="min-h-[80px] border-b border-gray-50 bg-gray-50/50"></div>
                @endfor
            </div>
        </div>
    </div>

    {{-- Reservations list --}}
    <div class="space-y-3">

        {{-- Pending approvals (admin/manager) --}}
        @if($isManager && $pendingCount > 0 && $status === 'all')
        <div class="bg-amber-50 rounded-xl border border-amber-200 p-4">
            <p class="text-xs font-semibold text-amber-700 mb-2">⏳ Aguardando aprovação ({{ $pendingCount }})</p>
            @foreach($reservations->where('status','pending') as $res)
            <div class="bg-white rounded-lg p-3 mb-2 border border-amber-100">
                <div class="flex items-start justify-between gap-2 mb-2">
                    <div>
                        <p class="text-sm font-semibold text-gray-900">
                            {{ $res->area?->icon }} {{ $res->area?->name }}
                        </p>
                        <p class="text-xs text-gray-500">
                            {{ $res->date->format('d/m') }} · {{ $res->timeRange() }}
                            · {{ $res->unit?->shortName() }}
                        </p>
                    </div>
                </div>
                <div class="flex gap-1.5">
                    <form method="POST" action="{{ route('reservations.approve', [$condo->slug, $res->id]) }}">
                        @csrf
                        <button class="text-xs px-2.5 py-1.5 rounded-lg bg-green-600 text-white font-medium hover:bg-green-700">
                            Aprovar
                        </button>
                    </form>
                    <button @click="rejectModal = {{ $res->id }}"
                            class="text-xs px-2.5 py-1.5 rounded-lg bg-red-50 text-red-600 border border-red-100 hover:bg-red-100">
                        Recusar
                    </button>
                </div>
                {{-- Reject modal --}}
                <div x-show="rejectModal === {{ $res->id }}" x-cloak class="mt-2">
                    <form method="POST" action="{{ route('reservations.reject', [$condo->slug, $res->id]) }}"
                          class="space-y-2">
                        @csrf
                        <textarea name="rejection_reason" rows="2" placeholder="Motivo da recusa (opcional)"
                                  class="w-full rounded-lg border border-gray-200 px-2 py-1.5 text-xs focus:outline-none focus:ring-1 focus:ring-red-300"></textarea>
                        <div class="flex gap-1.5">
                            <button type="submit" class="text-xs px-3 py-1.5 rounded-lg bg-red-600 text-white">Confirmar recusa</button>
                            <button type="button" @click="rejectModal = null" class="text-xs px-3 py-1.5 rounded-lg border border-gray-200 text-gray-500">Cancelar</button>
                        </div>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @endif

        {{-- All reservations list --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm">
            <div class="p-4 border-b border-gray-50">
                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">
                    Reservas do mês ({{ $reservations->count() }})
                </h3>
            </div>

            @if($reservations->isEmpty())
                <div class="p-8 text-center">
                    <p class="text-sm text-gray-400">Sem reservas neste período.</p>
                </div>
            @else
                <div class="divide-y divide-gray-50 max-h-96 overflow-y-auto">
                    @foreach($reservations as $res)
                    <div class="p-4">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-start gap-2 flex-1 min-w-0">
                                <span class="text-xl shrink-0">{{ $res->area?->icon }}</span>
                                <div class="min-w-0">
                                    <p class="text-sm font-medium text-gray-900 truncate">{{ $res->area?->name }}</p>
                                    <p class="text-xs text-gray-500">
                                        {{ $res->date->format('d/m') }} · {{ $res->timeRange() }}
                                    </p>
                                    <p class="text-xs text-gray-400">{{ $res->unit?->shortName() }} · {{ $res->requester?->name }}</p>
                                </div>
                            </div>
                            <div class="flex items-center gap-1.5 shrink-0">
                                <span class="text-xs px-2 py-0.5 rounded-full font-medium
                                    bg-{{ $res->statusColor() }}-100 text-{{ $res->statusColor() }}-700">
                                    {{ $res->statusLabel() }}
                                </span>
                                @if(in_array($res->status, ['pending','approved']))
                                <form method="POST" action="{{ route('reservations.cancel', [$condo->slug, $res->id]) }}">
                                    @csrf
                                    <button onclick="return confirm('Cancelar esta reserva?')"
                                            class="text-gray-300 hover:text-red-500 transition-colors">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </div>
                        @if($res->rejection_reason)
                            <p class="text-xs text-red-500 mt-1 ml-8">Motivo: {{ $res->rejection_reason }}</p>
                        @endif
                        @if($res->notes)
                            <p class="text-xs text-gray-400 mt-1 ml-8">{{ $res->notes }}</p>
                        @endif
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

</div>

{{-- Reservation request slide-over --}}
<div x-show="openForm" x-cloak class="fixed inset-0 z-50 flex justify-end">
    <div class="absolute inset-0 bg-black/20" @click="openForm = false"></div>
    <div class="relative w-full max-w-md bg-white shadow-2xl flex flex-col h-full">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-base font-semibold text-gray-900">Solicitar Reserva</h2>
            <button @click="openForm = false" class="text-gray-400 hover:text-gray-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="p-6 flex-1 overflow-y-auto">
            <form method="POST" action="{{ route('reservations.store', $condo->slug) }}" class="space-y-4">
                @csrf

                {{-- Area --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Área</label>
                    <select name="area_id" x-model="form.area_id"
                            @change="fetchSlots()"
                            required
                            class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        <option value="">Selecione a área...</option>
                        @foreach($areas as $area)
                            <option value="{{ $area->id }}">{{ $area->icon }} {{ $area->name }}</option>
                        @endforeach
                    </select>
                </div>

                {{-- Unit --}}
                @if($units->count() > 1)
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Unidade</label>
                    <select name="unit_id" x-model="form.unit_id" required
                            class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}">{{ $unit->shortName() }}</option>
                        @endforeach
                    </select>
                </div>
                @else
                    <input type="hidden" name="unit_id" value="{{ $units->first()?->id }}">
                @endif

                {{-- Date --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Data</label>
                    <input type="date" name="date" x-model="form.date"
                           @change="fetchSlots()"
                           min="{{ now()->toDateString() }}" required
                           class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>

                {{-- Occupied slots indicator --}}
                <div x-show="slots !== null && !loadingSlots">
                    <p class="text-xs font-medium text-gray-600 mb-1.5">Horários ocupados</p>
                    <div class="space-y-1">
                        <template x-if="slots && slots.taken && slots.taken.length > 0">
                            <div>
                                <template x-for="t in slots.taken" :key="t.start">
                                    <div class="flex items-center gap-2 text-xs">
                                        <span class="w-2 h-2 rounded-full"
                                              :class="t.status === 'approved' ? 'bg-red-400' : 'bg-amber-400'"></span>
                                        <span x-text="t.start + ' – ' + t.end"></span>
                                        <span class="text-gray-400" x-text="t.status === 'approved' ? 'Aprovada' : 'Pendente'"></span>
                                    </div>
                                </template>
                            </div>
                        </template>
                        <template x-if="!slots || !slots.taken || slots.taken.length === 0">
                            <p class="text-xs text-green-600">✓ Nenhuma reserva neste dia</p>
                        </template>
                    </div>
                    <p class="text-xs text-gray-400 mt-1" x-show="slots">
                        Funcionamento: <span x-text="slots?.open_time"></span> – <span x-text="slots?.close_time"></span>
                        · Máx. <span x-text="slots?.max_hours"></span>h
                    </p>
                </div>
                <div x-show="loadingSlots" class="text-xs text-gray-400">Verificando disponibilidade...</div>

                {{-- Times --}}
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Início</label>
                        <input type="time" name="start_time" x-model="form.start_time" required
                               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Término</label>
                        <input type="time" name="end_time" x-model="form.end_time" required
                               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                </div>

                {{-- Notes --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Observações <span class="text-gray-400">(opcional)</span></label>
                    <textarea name="notes" x-model="form.notes" rows="2" maxlength="300"
                              class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-indigo-400"></textarea>
                </div>

                <button type="submit"
                        class="w-full rounded-lg py-2.5 text-sm font-semibold text-white mt-2"
                        style="background: {{ $condo->primary_color }}">
                    Solicitar reserva
                </button>
            </form>
        </div>
    </div>
</div>

@endif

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
