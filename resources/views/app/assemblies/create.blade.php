@extends('layouts.app')
@section('title', 'Nova Assembleia')
@section('page-title', 'Nova Assembleia')

@section('content')

<div class="max-w-2xl"
     x-data="{
        items: [{ title: '', description: '', vote_enabled: true }],
        add()  { this.items.push({ title: '', description: '', vote_enabled: true }) },
        remove(i) { if (this.items.length > 1) this.items.splice(i, 1) }
     }">

    @if($errors->any())
    <div class="mb-5 rounded-xl bg-red-50 border border-red-200 px-5 py-3">
        <ul class="text-sm text-red-600 space-y-1">
            @foreach($errors->all() as $e)<li>• {{ $e }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('assemblies.store', $condo->slug) }}" class="space-y-5">
        @csrf

        {{-- Dados da assembleia --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-5">Dados da Assembleia</h3>
            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Título</label>
                    <input type="text" name="title" value="{{ old('title') }}" required maxlength="200"
                           placeholder="Ex: Assembleia Geral Ordinária 2026"
                           class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Descrição <span class="text-gray-400">(opcional)</span></label>
                    <textarea name="description" rows="2" maxlength="1000"
                              class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 resize-none">{{ old('description') }}</textarea>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Data</label>
                        <input type="date" name="date" value="{{ old('date') }}" required
                               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Hora</label>
                        <input type="time" name="time" value="{{ old('time') }}" required
                               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Formato</label>
                        <select name="type" required
                                class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                            <option value="presencial" {{ old('type','presencial')==='presencial'?'selected':'' }}>🏛️ Presencial</option>
                            <option value="online"     {{ old('type')==='online'?'selected':'' }}>💻 Online</option>
                            <option value="hibrida"    {{ old('type')==='hibrida'?'selected':'' }}>🔀 Híbrida</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Quórum <span class="text-gray-400">(%)</span></label>
                        <input type="number" name="quorum_percent" value="{{ old('quorum_percent') }}" min="1" max="100" step="0.01"
                               placeholder="Ex: 50"
                               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Local / Link <span class="text-gray-400">(opcional)</span></label>
                    <input type="text" name="location" value="{{ old('location') }}" maxlength="300"
                           placeholder="Salão de Festas ou https://meet.google.com/..."
                           class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>
            </div>
        </div>

        {{-- Pauta (agenda items) --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-center justify-between mb-5">
                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Pauta</h3>
                <button type="button" @click="add()"
                        class="flex items-center gap-1.5 text-xs font-medium text-indigo-600 hover:text-indigo-700">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                    Adicionar item
                </button>
            </div>

            <div class="space-y-4">
                <template x-for="(item, i) in items" :key="i">
                    <div class="p-4 rounded-xl border border-gray-100 bg-gray-50 space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-semibold text-gray-500" x-text="'Item ' + (i + 1)"></span>
                            <button type="button" @click="remove(i)" x-show="items.length > 1"
                                    class="text-xs text-red-400 hover:text-red-600 transition-colors">
                                Remover
                            </button>
                        </div>
                        <div>
                            <input type="text" :name="'items[' + i + '][title]'" x-model="item.title"
                                   placeholder="Título do item da pauta" required maxlength="200"
                                   class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        </div>
                        <div>
                            <textarea :name="'items[' + i + '][description]'" x-model="item.description"
                                      placeholder="Descrição (opcional)" rows="2"
                                      class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400 resize-none"></textarea>
                        </div>
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" :name="'items[' + i + '][vote_enabled]'" x-model="item.vote_enabled"
                                   class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-400">
                            <span class="text-sm text-gray-700">Habilitar votação neste item</span>
                        </label>
                    </div>
                </template>
            </div>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('assemblies.index', $condo->slug) }}"
               class="px-5 py-2.5 rounded-lg border border-gray-200 text-sm text-gray-600 hover:bg-gray-50 transition-colors">
                Cancelar
            </a>
            <button type="submit"
                    class="flex-1 rounded-lg py-2.5 text-sm font-semibold text-white transition-opacity hover:opacity-90"
                    style="background: {{ $condo->primary_color }}">
                Criar assembleia
            </button>
        </div>
    </form>
</div>

@endsection
