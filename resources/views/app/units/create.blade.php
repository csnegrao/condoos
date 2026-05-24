@extends('layouts.app')
@section('title', 'Nova Unidade')
@section('page-title', 'Nova Unidade')

@section('header-actions')
    <a href="{{ route('units.index', $condo->slug) }}" class="text-sm text-gray-500 hover:text-gray-700">← Unidades</a>
@endsection

@section('content')
<div class="max-w-2xl">
    <form method="POST" action="{{ route('units.store', $condo->slug) }}" class="space-y-5">
        @csrf

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 space-y-4">
            <h2 class="text-sm font-semibold text-gray-900">Dados da unidade</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Bloco / Torre</label>
                    <select name="block_id"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        <option value="">— Sem bloco —</option>
                        @foreach($blocks as $b)
                            <option value="{{ $b->id }}" {{ old('block_id') == $b->id ? 'selected' : '' }}>
                                {{ $b->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Número / Identificação *</label>
                    <input type="text" name="number" value="{{ old('number') }}" required
                           placeholder="101, 42B, Casa 3..."
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('number') border-red-400 @enderror">
                    @error('number')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Andar</label>
                    <input type="text" name="floor" value="{{ old('floor') }}"
                           placeholder="1, 2, Térreo, Cobertura..."
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Tipo *</label>
                    <select name="type"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        @foreach(['apartment' => 'Apartamento', 'house' => 'Casa', 'penthouse' => 'Cobertura', 'commercial' => 'Comercial'] as $val => $label)
                            <option value="{{ $val }}" {{ old('type', 'apartment') === $val ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">
                        Fração ideal
                        <span class="text-gray-400 font-normal">(para rateio)</span>
                    </label>
                    <input type="number" name="fraction" value="{{ old('fraction', '1') }}"
                           step="0.0001" min="0.0001"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Área (m²)</label>
                    <input type="number" name="area_sqm" value="{{ old('area_sqm') }}"
                           step="0.01" min="1" placeholder="65.50"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>

                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Observações</label>
                    <input type="text" name="notes" value="{{ old('notes') }}"
                           placeholder="Vaga de garagem, depósito, etc."
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('units.index', $condo->slug) }}"
               class="flex-1 text-center rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50">
                Cancelar
            </a>
            <button type="submit"
                    class="flex-1 rounded-xl px-4 py-2.5 text-sm font-semibold text-white"
                    style="background: {{ $condo->primary_color }}">
                Cadastrar unidade
            </button>
        </div>
    </form>
</div>
@endsection
