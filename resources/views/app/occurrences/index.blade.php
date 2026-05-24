@extends('layouts.app')
@section('title', 'Ocorrências')
@section('page-title', 'Ocorrências')

@section('header-actions')
    <button x-data @click="$dispatch('open-occurrence-form')"
            class="rounded-lg px-4 py-2 text-sm font-semibold text-white"
            style="background: {{ $condo->primary_color }}">
        + Registrar ocorrência
    </button>
@endsection

@section('content')

@php $isManager = auth()->user()->isAdmin() || auth()->user()->isManager(); @endphp

<div x-data="{
    openForm: false,
    manageId: null,
    manageForm: { status: '', assigned_to: '', resolution: '' },
}" @open-occurrence-form.window="openForm = true">

{{-- Status tabs + counts --}}
<div class="flex items-center gap-2 mb-5 flex-wrap">
    @foreach(['open' => 'Abertas', 'in_progress' => 'Em andamento', 'resolved' => 'Resolvidas', 'all' => 'Todas'] as $val => $lbl)
    <a href="{{ request()->fullUrlWithQuery(['status' => $val]) }}"
       class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium transition-colors
              {{ $status === $val ? 'text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}"
       style="{{ $status === $val ? 'background: '.$condo->primary_color : '' }}">
        {{ $lbl }}
        @if(isset($counts[$val]) && $counts[$val] > 0)
        <span class="px-1.5 py-0.5 rounded-full text-xs font-bold
            {{ $status === $val ? 'bg-white/30 text-white' : 'bg-red-100 text-red-600' }}">
            {{ $counts[$val] }}
        </span>
        @endif
    </a>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- List --}}
    <div class="lg:col-span-2 space-y-3">
        @forelse($occurrences as $occurrence)
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-start gap-3">
                <span class="text-2xl shrink-0 mt-0.5">{{ $occurrence->categoryIcon() }}</span>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <div class="flex items-center gap-2 flex-wrap mb-0.5">
                                <h3 class="font-semibold text-gray-900 text-sm">{{ $occurrence->title }}</h3>
                                <span class="text-xs px-1.5 py-0.5 rounded-full font-medium
                                    bg-{{ $occurrence->statusColor() }}-100 text-{{ $occurrence->statusColor() }}-700">
                                    {{ $occurrence->statusLabel() }}
                                </span>
                                @if($occurrence->priority !== 'normal')
                                <span class="text-xs px-1.5 py-0.5 rounded-full font-medium
                                    bg-{{ $occurrence->priorityColor() }}-100 text-{{ $occurrence->priorityColor() }}-700">
                                    {{ $occurrence->priorityLabel() }}
                                </span>
                                @endif
                            </div>
                            <p class="text-xs text-gray-400">
                                {{ $occurrence->categoryLabel() }}
                                @if($occurrence->unit) · {{ $occurrence->unit->shortName() }} @endif
                                · {{ $occurrence->reporter?->name }}
                                · {{ $occurrence->created_at->diffForHumans() }}
                            </p>
                        </div>
                        @if($isManager)
                        <button @click="manageId = {{ $occurrence->id }}; manageForm = {
                                status: '{{ $occurrence->status }}',
                                assigned_to: '{{ $occurrence->assigned_to ?? '' }}',
                                resolution: '{{ addslashes($occurrence->resolution ?? '') }}'
                            }" class="text-xs px-2 py-1 rounded-lg border border-gray-200 text-gray-500 hover:bg-gray-50 shrink-0">
                            Gerenciar
                        </button>
                        @endif
                    </div>

                    <p class="text-sm text-gray-600 mt-2 leading-relaxed">{{ Str::limit($occurrence->description, 250) }}</p>

                    @if($occurrence->assignee)
                    <p class="text-xs text-indigo-600 mt-1.5">👤 Atribuída a: {{ $occurrence->assignee->name }}</p>
                    @endif
                    @if($occurrence->resolution)
                    <div class="mt-2 bg-green-50 rounded-lg p-2.5">
                        <p class="text-xs font-medium text-green-700">Resolução:</p>
                        <p class="text-xs text-green-600 mt-0.5">{{ $occurrence->resolution }}</p>
                        @if($occurrence->resolved_at)
                        <p class="text-xs text-green-400 mt-0.5">{{ $occurrence->resolved_at->format('d/m/Y H:i') }}</p>
                        @endif
                    </div>
                    @endif

                    {{-- Manage panel (inline) --}}
                    @if($isManager)
                    <div x-show="manageId === {{ $occurrence->id }}" x-cloak
                         class="mt-3 bg-gray-50 rounded-xl p-4">
                        <form method="POST" action="{{ route('occurrences.update', [$condo->slug, $occurrence->id]) }}"
                              class="space-y-3">
                            @csrf @method('PATCH')
                            <div class="grid grid-cols-2 gap-3">
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Status</label>
                                    <select name="status" x-model="manageForm.status"
                                            class="w-full rounded-lg border border-gray-200 px-2 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-indigo-400">
                                        @foreach(\App\Models\Occurrence::statuses() as $k => $v)
                                            <option value="{{ $k }}">{{ $v }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-xs font-medium text-gray-600 mb-1">Atribuir a</label>
                                    <select name="assigned_to" x-model="manageForm.assigned_to"
                                            class="w-full rounded-lg border border-gray-200 px-2 py-2 text-xs focus:outline-none focus:ring-1 focus:ring-indigo-400">
                                        <option value="">Ninguém</option>
                                        @foreach($managers as $m)
                                            <option value="{{ $m->id }}">{{ $m->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-xs font-medium text-gray-600 mb-1">Resolução / resposta</label>
                                <textarea name="resolution" x-model="manageForm.resolution" rows="2"
                                          placeholder="Descreva a ação tomada..."
                                          class="w-full rounded-lg border border-gray-200 px-2 py-2 text-xs resize-none focus:outline-none focus:ring-1 focus:ring-indigo-400"></textarea>
                            </div>
                            <div class="flex gap-2">
                                <button type="submit" class="rounded-lg px-3 py-1.5 text-xs font-semibold text-white"
                                        style="background: {{ $condo->primary_color }}">Salvar</button>
                                <button type="button" @click="manageId = null"
                                        class="rounded-lg px-3 py-1.5 text-xs border border-gray-200 text-gray-500">Fechar</button>
                                <form method="POST" action="{{ route('occurrences.destroy', [$condo->slug, $occurrence->id]) }}"
                                      onsubmit="return confirm('Remover ocorrência?')" class="ml-auto">
                                    @csrf @method('DELETE')
                                    <button class="text-xs text-red-400 hover:text-red-600">Remover</button>
                                </form>
                            </div>
                        </form>
                    </div>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="bg-white rounded-xl border border-gray-100 p-12 text-center">
            <div class="text-5xl mb-3">✅</div>
            <p class="text-gray-500 font-medium">Sem ocorrências {{ $status !== 'all' ? \App\Models\Occurrence::statuses()[$status] ?? '' : '' }}</p>
            <p class="text-sm text-gray-400 mt-1">
                @if($status === 'open') Nenhuma ocorrência aberta no momento.
                @else Nenhuma ocorrência neste status. @endif
            </p>
        </div>
        @endforelse

        {{ $occurrences->links() }}
    </div>

    {{-- Sidebar --}}
    <div class="space-y-4">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-4">Status atual</h3>
            @foreach(['open' => ['label' => 'Abertas', 'color' => 'red'], 'in_progress' => ['label' => 'Em andamento', 'color' => 'amber'], 'resolved' => ['label' => 'Resolvidas', 'color' => 'green']] as $s => $info)
            <div class="flex items-center justify-between py-2 border-b border-gray-50 last:border-0">
                <div class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-{{ $info['color'] }}-400"></span>
                    <span class="text-sm text-gray-600">{{ $info['label'] }}</span>
                </div>
                <span class="font-bold text-gray-900">{{ $counts[$s] }}</span>
            </div>
            @endforeach
        </div>

        <div class="bg-blue-50 rounded-xl border border-blue-100 p-4">
            <p class="text-xs font-semibold text-blue-700 mb-2">📋 Como funciona</p>
            <ul class="space-y-1 text-xs text-blue-600">
                <li>• Qualquer morador pode registrar uma ocorrência.</li>
                <li>• O síndico/zelador gerencia e responde.</li>
                <li>• Marque como <strong>Resolvida</strong> após tratar.</li>
            </ul>
        </div>
    </div>
</div>

{{-- New occurrence slide-over --}}
<div x-show="openForm" x-cloak class="fixed inset-0 z-50 flex justify-end">
    <div class="absolute inset-0 bg-black/20" @click="openForm = false"></div>
    <div class="relative w-full max-w-md bg-white shadow-2xl flex flex-col h-full">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-base font-semibold text-gray-900">Registrar Ocorrência</h2>
            <button @click="openForm = false" class="text-gray-400 hover:text-gray-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="p-6 flex-1 overflow-y-auto">
            <form method="POST" action="{{ route('occurrences.store', $condo->slug) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Título</label>
                    <input type="text" name="title" required maxlength="150"
                           placeholder="Ex: Barulho excessivo no Ap. 301"
                           class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Categoria</label>
                        <select name="category" required
                                class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                            @foreach(\App\Models\Occurrence::categories() as $k => $v)
                                <option value="{{ $k }}">{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Prioridade</label>
                        <select name="priority" required
                                class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
                            @foreach(\App\Models\Announcement::priorities() as $k => $v)
                                <option value="{{ $k }}" {{ $k === 'normal' ? 'selected' : '' }}>{{ $v }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Descrição</label>
                    <textarea name="description" rows="5" required maxlength="3000"
                              placeholder="Descreva a ocorrência com detalhes..."
                              class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-indigo-400"></textarea>
                </div>
                <button type="submit" class="w-full rounded-lg py-2.5 text-sm font-semibold text-white"
                        style="background: {{ $condo->primary_color }}">
                    Registrar ocorrência
                </button>
            </form>
        </div>
    </div>
</div>

</div>

@if(session('success'))
<div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
     class="fixed bottom-5 right-5 z-50 bg-green-600 text-white text-sm px-5 py-3 rounded-xl shadow-lg">
    {{ session('success') }}
</div>
@endif

@endsection
