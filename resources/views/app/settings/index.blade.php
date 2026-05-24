@extends('layouts.app')
@section('title', 'Configurações')
@section('page-title', 'Configurações do Condomínio')

@section('content')

<div class="max-w-2xl mx-auto">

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

    <form method="POST" action="{{ route('settings.update', $condo->slug) }}" class="space-y-5">
        @csrf @method('PATCH')

        {{-- Identidade --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-5">Identidade</h3>

            <div class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nome do condomínio</label>
                        <input type="text" name="name" value="{{ old('name', $condo->name) }}" required maxlength="120"
                               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Slug (URL) <span class="text-gray-400">(não editável)</span></label>
                        <input type="text" value="{{ $condo->slug }}" disabled
                               class="w-full rounded-lg border border-gray-100 bg-gray-50 px-3 py-2.5 text-sm text-gray-400 cursor-not-allowed">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">CNPJ</label>
                        <input type="text" name="cnpj" value="{{ old('cnpj', $condo->cnpj) }}" maxlength="18"
                               placeholder="00.000.000/0001-00"
                               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">URL do logotipo</label>
                    <input type="url" name="logo_url" value="{{ old('logo_url', $condo->logo_url) }}" maxlength="500"
                           placeholder="https://..."
                           class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>

                <div x-data="{ color: '{{ old('primary_color', $condo->primary_color ?? '#4F46E5') }}' }">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Cor principal</label>
                    <div class="flex items-center gap-3">
                        <input type="color" x-model="color" name="primary_color"
                               class="h-10 w-16 rounded-lg border border-gray-200 cursor-pointer p-1">
                        <span class="text-sm font-mono text-gray-600" x-text="color"></span>
                        <div class="h-8 w-8 rounded-lg border border-gray-200 transition-colors" :style="'background:' + color"></div>
                    </div>
                    <p class="mt-1 text-xs text-gray-400">Usada em botões, cabeçalhos e destaques do sistema.</p>
                </div>
            </div>
        </div>

        {{-- Contato --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-5">Contato</h3>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Telefone</label>
                    <input type="text" name="phone" value="{{ old('phone', $condo->phone) }}" maxlength="20"
                           placeholder="(11) 99999-9999"
                           class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">E-mail</label>
                    <input type="email" name="email" value="{{ old('email', $condo->email) }}" maxlength="120"
                           class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>
            </div>
        </div>

        {{-- Endereço --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-5">Endereço</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Logradouro</label>
                    <input type="text" name="address" value="{{ old('address', $condo->address) }}" maxlength="200"
                           class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>
                <div class="grid grid-cols-3 gap-4">
                    <div class="col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Cidade</label>
                        <input type="text" name="city" value="{{ old('city', $condo->city) }}" maxlength="80"
                               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Estado (UF)</label>
                        <input type="text" name="state" value="{{ old('state', $condo->state) }}" maxlength="2"
                               placeholder="SP"
                               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">CEP</label>
                        <input type="text" name="zipcode" value="{{ old('zipcode', $condo->zipcode) }}" maxlength="9"
                               placeholder="00000-000"
                               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                </div>
            </div>
        </div>

        <button type="submit"
                class="w-full rounded-lg py-2.5 text-sm font-semibold text-white transition-opacity hover:opacity-90"
                style="background: {{ $condo->primary_color ?? '#4F46E5' }}">
            Salvar configurações
        </button>
    </form>
</div>

@endsection
