@extends('layouts.app')
@section('title', 'Novo Morador')
@section('page-title', 'Novo Morador')

@section('header-actions')
    <a href="{{ route('residents.index', $condo->slug) }}" class="text-sm text-gray-500 hover:text-gray-700">← Moradores</a>
@endsection

@section('content')
<div class="max-w-2xl">
    <form method="POST" action="{{ route('residents.store', $condo->slug) }}" class="space-y-5">
        @csrf

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 space-y-4">
            <h2 class="text-sm font-semibold text-gray-900">Dados pessoais</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2">
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Nome completo *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('name') border-red-400 @enderror">
                    @error('name')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">E-mail *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500 @error('email') border-red-400 @enderror">
                    @error('email')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Senha *</label>
                    <input type="password" name="password" required
                           placeholder="Mínimo 6 caracteres"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500">
                    @error('password')<p class="text-xs text-red-500 mt-1">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Telefone</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                           placeholder="(11) 99999-9999"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">CPF</label>
                    <input type="text" name="cpf" value="{{ old('cpf') }}"
                           placeholder="000.000.000-00"
                           class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 space-y-4">
            <h2 class="text-sm font-semibold text-gray-900">Vinculação à unidade</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Unidade</label>
                    <select name="unit_id"
                            class="w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        <option value="">— Definir depois —</option>
                        @foreach($freeUnits as $u)
                            <option value="{{ $u->id }}"
                                    {{ (old('unit_id', request('unit_id')) == $u->id) ? 'selected' : '' }}>
                                {{ $u->shortName() }} — {{ $u->typeLabel() }}
                                {{ $u->status === 'occupied' ? '(ocupada)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-1.5">Tipo de vínculo</label>
                    <div class="flex gap-3">
                        @foreach(['owner' => 'Proprietário', 'tenant' => 'Inquilino'] as $val => $label)
                        <label class="flex-1 cursor-pointer">
                            <input type="radio" name="resident_role" value="{{ $val }}" class="sr-only peer"
                                   {{ old('resident_role', request('role', 'owner')) === $val ? 'checked' : '' }}>
                            <div class="text-center py-2.5 rounded-xl border-2 border-gray-200 text-sm font-medium text-gray-600
                                        peer-checked:border-indigo-400 peer-checked:bg-indigo-50 peer-checked:text-indigo-700
                                        hover:border-gray-300 transition-colors cursor-pointer">
                                {{ $label }}
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('residents.index', $condo->slug) }}"
               class="flex-1 text-center rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50">
                Cancelar
            </a>
            <button type="submit"
                    class="flex-1 rounded-xl px-4 py-2.5 text-sm font-semibold text-white"
                    style="background: {{ $condo->primary_color }}">
                Cadastrar morador
            </button>
        </div>
    </form>
</div>
@endsection
