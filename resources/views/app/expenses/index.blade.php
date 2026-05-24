@extends('layouts.app')
@section('title', 'Despesas')
@section('page-title', 'Despesas')

@section('header-actions')
    <button x-data @click="$dispatch('open-expense-form')"
            class="rounded-lg px-4 py-2 text-sm font-semibold text-white"
            style="background: {{ $condo->primary_color }}">
        + Nova despesa
    </button>
@endsection

@section('content')

<div x-data="{
    open: false,
    editId: null,
    form: { category: '', description: '', amount: '', date: '{{ now()->toDateString() }}', paid_to: '', notes: '' },
}" @open-expense-form.window="open = true; editId = null; form = { category: '', description: '', amount: '', date: '{{ now()->toDateString() }}', paid_to: '', notes: '' }">

{{-- Month / Year filter --}}
<div class="flex items-center gap-3 mb-5">
    <form method="GET" class="flex items-center gap-2">
        <select name="month" onchange="this.form.submit()"
                class="rounded-lg border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-400">
            @foreach(range(1,12) as $m)
                <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::create(null,$m)->translatedFormat('F') }}
                </option>
            @endforeach
        </select>
        <select name="year" onchange="this.form.submit()"
                class="rounded-lg border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-400">
            @foreach(range(now()->year-2, now()->year+1) as $y)
                <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
            @endforeach
        </select>
    </form>
    <span class="text-sm text-gray-500">
        Total: <strong class="text-gray-900">R$ {{ number_format($totalMonth, 2, ',', '.') }}</strong>
    </span>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- Left: category breakdown + sparkline --}}
    <div class="space-y-4">

        {{-- By category --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-4">Por categoria</h3>
            @if($byCategory->isEmpty())
                <p class="text-sm text-gray-400 text-center py-4">Sem despesas neste período.</p>
            @else
                <div class="space-y-3">
                    @foreach($byCategory as $cat => $total)
                        @php $label = $categories[$cat] ?? $cat; $pct = $totalMonth > 0 ? round($total/$totalMonth*100) : 0; @endphp
                        <div>
                            <div class="flex justify-between text-xs mb-1">
                                <span class="text-gray-600 font-medium">{{ $label }}</span>
                                <span class="text-gray-500">R$ {{ number_format($total, 2, ',', '.') }} ({{ $pct }}%)</span>
                            </div>
                            <div class="h-1.5 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full rounded-full" style="width: {{ $pct }}%; background: {{ $condo->primary_color }}"></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Year sparkline (text-based) --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Evolução {{ $year }}</h3>
            @php $maxY = max(array_values($yearTotals) ?: [1]); @endphp
            <div class="flex items-end gap-1 h-16">
                @foreach($yearTotals as $m => $total)
                    @php $h = $maxY > 0 ? max(4, round($total / $maxY * 100)) : 4; @endphp
                    <div class="flex-1 flex flex-col items-center gap-1">
                        <div class="w-full rounded-t"
                             style="height: {{ $h }}%; min-height: 4px; background: {{ $m == $month ? $condo->primary_color : '#e5e7eb' }}"></div>
                        <span class="text-xs text-gray-400">{{ $m }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    {{-- Right: expenses table --}}
    <div class="lg:col-span-2">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">

            @if($expenses->isEmpty())
                <div class="p-16 text-center">
                    <div class="text-5xl mb-3">🧾</div>
                    <p class="text-gray-400 text-sm">Sem despesas registradas neste período.</p>
                    <button x-data @click="$dispatch('open-expense-form')"
                            class="mt-3 text-sm text-indigo-600 hover:underline">
                        Registrar primeira despesa →
                    </button>
                </div>
            @else
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 border-b border-gray-100">
                        <tr>
                            <th class="text-left px-5 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Descrição</th>
                            <th class="text-left px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider hidden sm:table-cell">Categoria</th>
                            <th class="text-right px-4 py-3 text-xs font-semibold text-gray-500 uppercase tracking-wider">Valor</th>
                            <th class="text-right px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($expenses as $expense)
                        <tr class="hover:bg-gray-50 transition-colors group">
                            <td class="px-5 py-3">
                                <p class="font-medium text-gray-900">{{ $expense->description }}</p>
                                <p class="text-xs text-gray-400">
                                    {{ $expense->date->format('d/m/Y') }}
                                    @if($expense->paid_to) · {{ $expense->paid_to }} @endif
                                </p>
                            </td>
                            <td class="px-4 py-3 hidden sm:table-cell">
                                <span class="text-xs px-2 py-0.5 rounded-full font-medium
                                    bg-{{ $expense->categoryColor() }}-100 text-{{ $expense->categoryColor() }}-700">
                                    {{ $expense->categoryLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right font-semibold text-gray-900">
                                R$ {{ number_format($expense->amount, 2, ',', '.') }}
                            </td>
                            <td class="px-5 py-3 text-right">
                                <div class="flex items-center justify-end gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                                    {{-- Edit --}}
                                    <button @click="open = true; editId = {{ $expense->id }}; form = {
                                            category: '{{ $expense->category }}',
                                            description: '{{ addslashes($expense->description) }}',
                                            amount: '{{ $expense->amount }}',
                                            date: '{{ $expense->date->toDateString() }}',
                                            paid_to: '{{ addslashes($expense->paid_to ?? '') }}',
                                            notes: '{{ addslashes($expense->notes ?? '') }}'
                                        }"
                                        class="text-xs px-2 py-1 rounded-lg text-indigo-600 hover:bg-indigo-50">
                                        Editar
                                    </button>
                                    {{-- Delete --}}
                                    <form method="POST" action="{{ route('expenses.destroy', [$condo->slug, $expense->id]) }}"
                                          onsubmit="return confirm('Remover despesa?')">
                                        @csrf @method('DELETE')
                                        <button class="text-xs px-2 py-1 rounded-lg text-red-500 hover:bg-red-50">
                                            Remover
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot class="border-t-2 border-gray-100 bg-gray-50">
                        <tr>
                            <td colspan="2" class="px-5 py-3 text-sm font-semibold text-gray-700">Total do mês</td>
                            <td class="px-4 py-3 text-right text-sm font-bold text-gray-900">
                                R$ {{ number_format($totalMonth, 2, ',', '.') }}
                            </td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>
            @endif
        </div>
    </div>
</div>

{{-- Slide-over form --}}
<div x-show="open" x-cloak class="fixed inset-0 z-50 flex justify-end">
    <div class="absolute inset-0 bg-black/20" @click="open = false"></div>
    <div class="relative w-full max-w-md bg-white shadow-2xl flex flex-col h-full overflow-y-auto">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-base font-semibold text-gray-900" x-text="editId ? 'Editar despesa' : 'Nova despesa'"></h2>
            <button @click="open = false" class="text-gray-400 hover:text-gray-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        <div class="p-6 flex-1">
            {{-- Create form --}}
            <form x-show="!editId" method="POST" action="{{ route('expenses.store', $condo->slug) }}" class="space-y-4">
                @csrf
                @include('app.expenses._form', ['form' => null])
                <button type="submit"
                        class="w-full rounded-lg py-2.5 text-sm font-semibold text-white mt-2"
                        style="background: {{ $condo->primary_color }}">
                    Registrar despesa
                </button>
            </form>

            {{-- Edit forms (one per expense) --}}
            @foreach($expenses as $expense)
            <form x-show="editId === {{ $expense->id }}" x-cloak
                  method="POST" action="{{ route('expenses.update', [$condo->slug, $expense->id]) }}"
                  class="space-y-4">
                @csrf @method('PATCH')
                @include('app.expenses._form', ['form' => $expense])
                <button type="submit"
                        class="w-full rounded-lg py-2.5 text-sm font-semibold text-white mt-2"
                        style="background: {{ $condo->primary_color }}">
                    Salvar alterações
                </button>
            </form>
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

@endsection
