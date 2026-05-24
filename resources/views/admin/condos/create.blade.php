@extends('layouts.admin')
@section('title', 'Novo Condomínio')
@section('page-title', 'Novo Condomínio')

@section('content')

<div class="max-w-2xl">

    @if($errors->any())
    <div class="mb-5 rounded-xl bg-red-500/10 border border-red-500/20 px-5 py-3">
        <ul class="text-sm text-red-400 space-y-1">
            @foreach($errors->all() as $e)<li>• {{ $e }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('admin.condos.store') }}" class="space-y-5">
        @csrf

        {{-- Dados do condomínio --}}
        <div class="bg-slate-900 rounded-xl border border-slate-800 p-6">
            <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-5">Dados do condomínio</h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1.5">Nome</label>
                    <input type="text" name="name" value="{{ old('name') }}" required maxlength="120"
                           placeholder="Residencial Vila das Flores"
                           class="w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Slug (URL)</label>
                        <input type="text" name="slug" value="{{ old('slug') }}" required maxlength="60"
                               placeholder="vila-das-flores"
                               class="w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <p class="text-xs text-slate-500 mt-1">condoos.sl20.com.br/<em>slug</em></p>
                    </div>
                    <div x-data="{ color: '{{ old('primary_color', '#4F46E5') }}' }">
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Cor principal</label>
                        <div class="flex items-center gap-2">
                            <input type="color" x-model="color" name="primary_color"
                                   class="h-10 w-14 rounded-lg border border-slate-700 cursor-pointer bg-slate-800 p-1">
                            <span class="text-xs font-mono text-slate-400" x-text="color"></span>
                        </div>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Cidade</label>
                        <input type="text" name="city" value="{{ old('city') }}" maxlength="80"
                               class="w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Estado (UF)</label>
                        <input type="text" name="state" value="{{ old('state') }}" maxlength="2"
                               placeholder="SP"
                               class="w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
            </div>
        </div>

        {{-- Admin do condomínio --}}
        <div class="bg-slate-900 rounded-xl border border-slate-800 p-6">
            <h3 class="text-xs font-semibold text-slate-400 uppercase tracking-wider mb-5">Usuário síndico</h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-1.5">Nome completo</label>
                    <input type="text" name="admin_name" value="{{ old('admin_name') }}" required maxlength="120"
                           class="w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">E-mail</label>
                        <input type="email" name="admin_email" value="{{ old('admin_email') }}" required
                               class="w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-1.5">Senha inicial</label>
                        <input type="text" name="admin_password" value="{{ old('admin_password') }}" required minlength="6"
                               placeholder="Mínimo 6 caracteres"
                               class="w-full rounded-lg bg-slate-800 border border-slate-700 px-3 py-2.5 text-sm text-white placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    </div>
                </div>
            </div>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('admin.condos.index') }}"
               class="px-5 py-2.5 rounded-lg border border-slate-700 text-sm text-slate-300 hover:bg-slate-800 transition-colors">
                Cancelar
            </a>
            <button type="submit"
                    class="flex-1 rounded-lg bg-indigo-600 hover:bg-indigo-700 py-2.5 text-sm font-semibold text-white transition-colors">
                Criar condomínio
            </button>
        </div>
    </form>
</div>

@endsection
