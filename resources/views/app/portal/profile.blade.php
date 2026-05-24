@extends('layouts.app')
@section('title', 'Meu Perfil')
@section('page-title', 'Meu Perfil')

@section('content')

<div class="max-w-xl mx-auto">

    @if(session('success'))
    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
         class="mb-5 rounded-xl bg-green-50 border border-green-200 px-5 py-3 text-sm text-green-700 font-medium">
        ✓ {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="mb-5 rounded-xl bg-red-50 border border-red-200 px-5 py-3">
        <ul class="text-sm text-red-600 space-y-1">
            @foreach($errors->all() as $e)<li>• {{ $e }}</li>@endforeach
        </ul>
    </div>
    @endif

    {{-- Unit info (read-only) --}}
    @if($user->unit)
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 mb-5">
        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-4">Minha Unidade</h3>
        <div class="flex items-center gap-4">
            <div class="h-12 w-12 rounded-xl flex items-center justify-center text-white font-bold text-sm"
                 style="background: {{ $condo->primary_color }}">
                {{ substr($user->unit->number, 0, 3) }}
            </div>
            <div>
                <p class="font-semibold text-gray-900">{{ $user->unit->shortName() }}</p>
                <p class="text-sm text-gray-500">{{ $user->unit->typeLabel() }}{{ $user->unit->floor ? ' · ' . $user->unit->floor . 'º andar' : '' }}</p>
                <p class="text-xs text-gray-400 mt-0.5">{{ $user->roleLabel() }}</p>
            </div>
        </div>
    </div>
    @endif

    {{-- Edit form --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
        <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-5">Dados Pessoais</h3>

        <form method="POST" action="{{ route('portal.profile.update', $condo->slug) }}" class="space-y-5">
            @csrf @method('PATCH')

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Nome completo</label>
                <input type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="120"
                       class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">E-mail <span class="text-gray-400">(não editável)</span></label>
                <input type="email" value="{{ $user->email }}" disabled
                       class="w-full rounded-lg border border-gray-100 bg-gray-50 px-3 py-2.5 text-sm text-gray-400 cursor-not-allowed">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Telefone</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="20"
                           placeholder="(11) 99999-9999"
                           class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">CPF</label>
                    <input type="text" name="cpf" value="{{ old('cpf', $user->cpf) }}" maxlength="14"
                           placeholder="000.000.000-00"
                           class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>
            </div>

            <hr class="border-gray-100">

            <div>
                <h4 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Alterar senha <span class="text-gray-400 font-normal normal-case">(deixe em branco para manter)</span></h4>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nova senha</label>
                        <input type="password" name="password" minlength="6"
                               placeholder="Mínimo 6 caracteres"
                               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Confirmar nova senha</label>
                        <input type="password" name="password_confirmation"
                               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                </div>
            </div>

            <button type="submit"
                    class="w-full rounded-lg py-2.5 text-sm font-semibold text-white transition-opacity hover:opacity-90"
                    style="background: {{ $condo->primary_color }}">
                Salvar alterações
            </button>
        </form>
    </div>

</div>

@endsection
