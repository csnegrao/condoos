@extends('layouts.app')
@section('title', $fee->description)
@section('page-title', $fee->description)

@section('header-actions')
    <a href="{{ route('fees.index', $condo->slug) }}"
       class="text-sm text-gray-500 hover:text-gray-700">← Voltar</a>
@endsection

@section('content')

{{-- Summary bar --}}
<div class="grid grid-cols-2 lg:grid-cols-5 gap-4 mb-6">
    @foreach([
        ['Período',    $fee->monthLabel(),                                               'gray'],
        ['Vencimento', $fee->due_date->format('d/m/Y'),                                 'gray'],
        ['Cobrado',    'R$ '.number_format($fee->totalBilled(),2,',','.'),              'indigo'],
        ['Recebido',   'R$ '.number_format($fee->totalPaid(),2,',','.'),               'green'],
        ['Em aberto',  'R$ '.number_format($fee->totalPending(),2,',','.'),            'amber'],
    ] as [$lbl, $val, $col])
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
        <p class="text-xs font-medium text-gray-400 uppercase tracking-wider mb-1">{{ $lbl }}</p>
        <p class="text-base font-bold text-{{ $col }}-700">{{ $val }}</p>
    </div>
    @endforeach
</div>

{{-- Progress + actions --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5 mb-5 flex flex-col sm:flex-row sm:items-center gap-4">
    <div class="flex-1">
        @php $pct = $fee->totalBilled() > 0 ? round($fee->totalPaid() / $fee->totalBilled() * 100) : 0; @endphp
        <div class="flex justify-between text-xs text-gray-500 mb-1">
            <span>{{ $pct }}% recebido — {{ $fee->paidCount() }}/{{ $fee->totalUnits() }} unidades pagas</span>
            <span class="px-2 py-0.5 rounded-full text-xs font-medium
                bg-{{ $fee->statusColor() }}-100 text-{{ $fee->statusColor() }}-700">
                {{ $fee->statusLabel() }}
            </span>
        </div>
        <div class="h-3 bg-gray-100 rounded-full overflow-hidden">
            <div class="h-full rounded-full bg-green-400 transition-all" style="width: {{ $pct }}%"></div>
        </div>
        <p class="text-xs text-gray-400 mt-1.5">
            Criado por {{ $fee->creator?->name ?? 'sistema' }}
            @if($fee->notes) · {{ $fee->notes }} @endif
        </p>
    </div>

    @if($fee->status !== 'closed')
    <div class="flex gap-2 shrink-0">
        @php $pendingOverdue = $fee->charges()->where('status','pending')->where('due_date','<',now()->toDateString())->count(); @endphp
        @if($pendingOverdue > 0)
        <form method="POST" action="{{ route('fees.sync-overdue', [$condo->slug, $fee->id]) }}">
            @csrf
            <button class="rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs font-medium text-amber-700 hover:bg-amber-100">
                Marcar {{ $pendingOverdue }} em atraso
            </button>
        </form>
        @endif
        <form method="POST" action="{{ route('fees.close', [$condo->slug, $fee->id]) }}"
              onsubmit="return confirm('Encerrar esta taxa? Esta ação é permanente.')">
            @csrf
            <button class="rounded-lg border border-gray-200 px-3 py-2 text-xs font-medium text-gray-600 hover:bg-gray-50">
                Encerrar taxa
            </button>
        </form>
    </div>
    @endif
</div>

{{-- Charges table --}}
<div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">

    {{-- Filter tabs --}}
    <div class="flex items-center gap-1 border-b border-gray-100 px-5 pt-4 pb-0"
         x-data="{ tab: 'all' }">
        @foreach([['all','Todas',$fee->totalUnits(),'gray'],['pending','Pendentes',$fee->pendingCount(),'amber'],['paid','Pagas',$fee->paidCount(),'green'],['overdue','Atrasadas',$fee->overdueCount(),'red']] as [$t,$l,$c,$col])
        <button @click="tab = '{{ $t }}'"
                :class="tab === '{{ $t }}' ? 'border-b-2 border-indigo-500 text-indigo-600 font-semibold' : 'text-gray-500 hover:text-gray-700'"
                class="px-4 py-3 text-sm transition-colors whitespace-nowrap">
            {{ $l }}
            @if($c > 0)<span class="ml-1 text-xs bg-{{ $col }}-100 text-{{ $col }}-700 px-1.5 py-0.5 rounded-full">{{ $c }}</span>@endif
        </button>
        @endforeach

        <div class="ml-auto pb-3">
            <p class="text-xs text-gray-400">{{ $fee->charges->count() }} registros</p>
        </div>
    </div>

    <div x-data="{ tab: 'all', payModal: null, exemptModal: null }">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b border-gray-100">
                <tr>
                    <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Unidade</th>
                    <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden sm:table-cell">Morador</th>
                    <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Valor</th>
                    <th class="text-center px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="text-right px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Ações</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($fee->charges->sortBy(fn($c) => [$c->status === 'overdue' ? 0 : ($c->status === 'pending' ? 1 : 2), $c->unit?->block?->name, $c->unit?->number]) as $charge)
                <tr class="hover:bg-gray-50 transition-colors"
                    x-show="tab === 'all' || tab === '{{ $charge->status }}'">
                    <td class="px-5 py-3">
                        <div class="flex items-center gap-2">
                            <div class="h-7 w-7 rounded-lg text-xs font-bold text-white flex items-center justify-center shrink-0"
                                 style="background: {{ $condo->primary_color }}">
                                {{ substr($charge->unit?->number ?? '?', 0, 2) }}
                            </div>
                            <div>
                                <p class="font-medium text-gray-900 text-xs">{{ $charge->unit?->shortName() ?? 'Unidade removida' }}</p>
                                @if($charge->paid_at)
                                    <p class="text-xs text-gray-400">Pago {{ $charge->paid_at->format('d/m/Y') }}</p>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-3 hidden sm:table-cell">
                        @php $resident = $charge->unit?->tenant ?? $charge->unit?->owner; @endphp
                        <p class="text-xs text-gray-600">{{ $resident?->name ?? '—' }}</p>
                    </td>
                    <td class="px-4 py-3 text-right">
                        <p class="font-semibold text-gray-900 text-sm">R$ {{ number_format($charge->amount, 2, ',', '.') }}</p>
                        @if($charge->payment_method)
                            <p class="text-xs text-gray-400">{{ $charge->payment_method }}</p>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-center">
                        <span class="text-xs px-2 py-0.5 rounded-full font-medium
                            bg-{{ $charge->statusColor() }}-100 text-{{ $charge->statusColor() }}-700">
                            {{ $charge->statusLabel() }}
                        </span>
                        @if($charge->notes && $charge->status === 'exempt')
                            <p class="text-xs text-gray-400 mt-0.5">{{ $charge->notes }}</p>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-right">
                        <div class="flex items-center justify-end gap-1">
                            @if($charge->status === 'pending' || $charge->status === 'overdue')
                                {{-- Pay button --}}
                                <button @click="payModal = {{ $charge->id }}"
                                        class="text-xs px-2 py-1 rounded-lg bg-green-50 text-green-700 hover:bg-green-100 font-medium">
                                    Pago
                                </button>
                                {{-- Exempt --}}
                                <button @click="exemptModal = {{ $charge->id }}"
                                        class="text-xs px-2 py-1 rounded-lg bg-gray-50 text-gray-600 hover:bg-gray-100">
                                    Isentar
                                </button>
                                @if($charge->status === 'pending' && $charge->isOverduable())
                                <form method="POST" action="{{ route('charges.overdue', [$condo->slug, $charge->id]) }}">
                                    @csrf
                                    <button class="text-xs px-2 py-1 rounded-lg bg-red-50 text-red-600 hover:bg-red-100">
                                        Atrasar
                                    </button>
                                </form>
                                @endif
                            @endif
                            @if($charge->status === 'paid' || $charge->status === 'exempt')
                                <form method="POST" action="{{ route('charges.reopen', [$condo->slug, $charge->id]) }}"
                                      onsubmit="return confirm('Reabrir como pendente?')">
                                    @csrf
                                    <button class="text-xs px-2 py-1 rounded-lg text-gray-400 hover:text-gray-600 hover:bg-gray-50">
                                        Reabrir
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                </tr>

                {{-- Pay modal --}}
                <tr x-show="payModal === {{ $charge->id }}" x-cloak class="bg-green-50">
                    <td colspan="5" class="px-5 py-4">
                        <form method="POST" action="{{ route('charges.mark-paid', [$condo->slug, $charge->id]) }}"
                              class="flex flex-wrap items-end gap-3">
                            @csrf
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Data do pagamento</label>
                                <input type="date" name="paid_at" value="{{ now()->toDateString() }}" required
                                       class="rounded-lg border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-green-400">
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Forma de pagamento</label>
                                <select name="payment_method"
                                        class="rounded-lg border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-green-400">
                                    <option value="">Não informado</option>
                                    <option>Pix</option>
                                    <option>Boleto</option>
                                    <option>Transferência</option>
                                    <option>Dinheiro</option>
                                    <option>Débito</option>
                                    <option>Crédito</option>
                                </select>
                            </div>
                            <div class="flex gap-2">
                                <button type="submit"
                                        class="rounded-lg px-4 py-2 text-sm font-semibold text-white bg-green-600 hover:bg-green-700">
                                    Confirmar pagamento
                                </button>
                                <button type="button" @click="payModal = null"
                                        class="rounded-lg px-4 py-2 text-sm text-gray-600 border border-gray-200 hover:bg-gray-100">
                                    Cancelar
                                </button>
                            </div>
                        </form>
                    </td>
                </tr>

                {{-- Exempt modal --}}
                <tr x-show="exemptModal === {{ $charge->id }}" x-cloak class="bg-gray-50">
                    <td colspan="5" class="px-5 py-4">
                        <form method="POST" action="{{ route('charges.exempt', [$condo->slug, $charge->id]) }}"
                              class="flex flex-wrap items-end gap-3">
                            @csrf
                            <div class="flex-1 min-w-48">
                                <label class="block text-xs font-medium text-gray-600 mb-1">Motivo da isenção</label>
                                <input type="text" name="notes" placeholder="Ex: Morador em viagem longa..." maxlength="200"
                                       class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-gray-400">
                            </div>
                            <div class="flex gap-2">
                                <button type="submit"
                                        class="rounded-lg px-4 py-2 text-sm font-semibold text-white bg-gray-600 hover:bg-gray-700">
                                    Isentar
                                </button>
                                <button type="button" @click="exemptModal = null"
                                        class="rounded-lg px-4 py-2 text-sm text-gray-600 border border-gray-200 hover:bg-gray-100">
                                    Cancelar
                                </button>
                            </div>
                        </form>
                    </td>
                </tr>

                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
