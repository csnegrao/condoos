@extends('layouts.app')
@section('title', 'Nova Taxa')
@section('page-title', 'Nova Taxa Condominial')

@section('content')
<div class="max-w-2xl mx-auto">

    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">

        <div class="mb-6">
            <h2 class="text-base font-semibold text-gray-900">Lançar taxa para todas as unidades</h2>
            <p class="text-sm text-gray-500 mt-1">
                A taxa será gerada automaticamente para as {{ $unitCount }} unidades cadastradas.
            </p>
        </div>

        @if($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 p-4">
                <ul class="text-sm text-red-600 space-y-1">
                    @foreach($errors->all() as $e)<li>• {{ $e }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('fees.store', $condo->slug) }}" class="space-y-5">
            @csrf

            {{-- Description --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Descrição</label>
                <input type="text" name="description" value="{{ old('description') }}"
                       placeholder="Ex: Taxa de condomínio — Maio/2026"
                       required maxlength="120"
                       class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>

            {{-- Period --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mês</label>
                    <select name="month" required
                            class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        @foreach(range(1,12) as $m)
                            <option value="{{ $m }}" {{ (old('month', now()->month) == $m) ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create(null,$m)->translatedFormat('F') }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ano</label>
                    <select name="year" required
                            class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        @foreach(range(now()->year-1, now()->year+2) as $y)
                            <option value="{{ $y }}" {{ (old('year', now()->year) == $y) ? 'selected' : '' }}>{{ $y }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            {{-- Amount + Distribution --}}
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Valor base (R$)</label>
                    <input type="number" name="base_amount" value="{{ old('base_amount') }}"
                           min="0.01" step="0.01" placeholder="0,00" required
                           class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Distribuição</label>
                    <select name="distribution" required
                            class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        <option value="flat" {{ old('distribution','flat') === 'flat' ? 'selected' : '' }}>Valor fixo por unidade</option>
                        <option value="proportional" {{ old('distribution') === 'proportional' ? 'selected' : '' }}>Proporcional (fração)</option>
                    </select>
                </div>
            </div>

            {{-- Due date --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Data de vencimento</label>
                <input type="date" name="due_date" value="{{ old('due_date') }}" required
                       class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>

            {{-- Notes --}}
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Observações <span class="text-gray-400">(opcional)</span></label>
                <textarea name="notes" rows="2" maxlength="500" placeholder="Informações adicionais..."
                          class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-indigo-400">{{ old('notes') }}</textarea>
            </div>

            {{-- Callout --}}
            <div class="rounded-lg bg-indigo-50 border border-indigo-100 p-4 text-sm text-indigo-700">
                <p class="font-medium mb-1">ℹ️ Como funciona</p>
                <ul class="space-y-1 text-xs text-indigo-600">
                    <li>• <strong>Valor fixo:</strong> todas as unidades recebem exatamente o valor base.</li>
                    <li>• <strong>Proporcional:</strong> o valor é dividido pela fração de cada unidade.</li>
                    <li>• {{ $unitCount }} cobrança(s) serão geradas automaticamente.</li>
                </ul>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="submit"
                        class="flex-1 rounded-lg py-2.5 text-sm font-semibold text-white transition-opacity hover:opacity-90"
                        style="background: {{ $condo->primary_color }}">
                    Lançar taxa
                </button>
                <a href="{{ route('fees.index', $condo->slug) }}"
                   class="flex-1 rounded-lg py-2.5 text-sm font-medium text-center text-gray-600 border border-gray-200 hover:bg-gray-50">
                    Cancelar
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
