@extends('layouts.app')
@section('title', 'Comunicados')
@section('page-title', 'Comunicados')

@section('header-actions')
    @if(auth()->user()->isAdmin() || auth()->user()->isManager())
    <button x-data @click="$dispatch('open-announcement-form')"
            class="rounded-lg px-4 py-2 text-sm font-semibold text-white"
            style="background: {{ $condo->primary_color }}">
        + Novo comunicado
    </button>
    @endif
@endsection

@section('content')

@php $isManager = auth()->user()->isAdmin() || auth()->user()->isManager(); @endphp

<div x-data="{
    open: false,
    editId: null,
    form: { title: '', body: '', category: 'general', priority: 'normal', pinned: false }
}" @open-announcement-form.window="open = true; editId = null; form = { title: '', body: '', category: 'general', priority: 'normal', pinned: false }">

{{-- Filters --}}
<div class="flex flex-wrap gap-2 mb-5">
    @foreach(['all' => 'Todos'] + \App\Models\Announcement::categories() as $val => $lbl)
    <a href="{{ request()->fullUrlWithQuery(['category' => $val, 'priority' => $priority]) }}"
       class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors
              {{ $category === $val ? 'text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}"
       style="{{ $category === $val ? 'background: '.$condo->primary_color : '' }}">
        {{ $lbl }}
    </a>
    @endforeach

    <div class="ml-auto flex gap-2">
        @foreach(['all' => 'Qualquer prioridade', 'urgent' => '🔴 Urgente', 'high' => '🟠 Alta'] as $val => $lbl)
        <a href="{{ request()->fullUrlWithQuery(['priority' => $val, 'category' => $category]) }}"
           class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors
                  {{ $priority === $val ? 'text-white' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50' }}"
           style="{{ $priority === $val ? 'background: '.$condo->primary_color : '' }}">
            {{ $lbl }}
        </a>
        @endforeach
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- Main list --}}
    <div class="lg:col-span-2 space-y-3">

        {{-- Pinned (only on unfiltered view) --}}
        @if($category === 'all' && $priority === 'all' && $pinned->isNotEmpty() && request()->page <= 1)
        @foreach($pinned as $a)
        <div class="bg-amber-50 rounded-xl border border-amber-200 p-5 relative">
            <span class="absolute top-3 right-3 text-xs text-amber-600 font-medium">📌 Fixado</span>
            <div class="flex items-start gap-3">
                <span class="text-2xl">{{ $a->categoryColor() === 'orange' ? '🔧' : ($a->categoryColor() === 'red' ? '🔒' : ($a->categoryColor() === 'indigo' ? '💰' : ($a->categoryColor() === 'purple' ? '🎉' : '📢'))) }}</span>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2 mb-1 flex-wrap">
                        <h3 class="font-semibold text-gray-900">{{ $a->title }}</h3>
                        @if($a->priority !== 'normal')
                        <span class="text-xs px-1.5 py-0.5 rounded-full bg-{{ $a->priorityColor() }}-100 text-{{ $a->priorityColor() }}-700 font-medium">
                            {{ $a->priorityLabel() }}
                        </span>
                        @endif
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed whitespace-pre-line">{{ $a->body }}</p>
                    <p class="text-xs text-gray-400 mt-2">{{ $a->author?->name }} · {{ $a->created_at->diffForHumans() }}</p>
                </div>
                @if($isManager)
                <div class="flex gap-1 shrink-0">
                    <button @click="open = true; editId = {{ $a->id }}; form = {
                            title: '{{ addslashes($a->title) }}',
                            body: {{ json_encode($a->body) }},
                            category: '{{ $a->category }}',
                            priority: '{{ $a->priority }}',
                            pinned: {{ $a->pinned ? 'true' : 'false' }}
                        }" class="text-gray-300 hover:text-indigo-500 p-1">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    </button>
                </div>
                @endif
            </div>
        </div>
        @endforeach
        @endif

        {{-- Paginated list --}}
        @forelse($announcements as $a)
        @if(!$a->pinned || $category !== 'all' || $priority !== 'all' || request()->page > 1)
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-start gap-3">
                <div class="h-9 w-9 rounded-xl shrink-0 flex items-center justify-center text-lg
                    bg-{{ $a->categoryColor() }}-100">
                    {{ match($a->category) {
                        'maintenance' => '🔧',
                        'security'    => '🔒',
                        'finance'     => '💰',
                        'event'       => '🎉',
                        default       => '📢',
                    } }}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-start justify-between gap-2">
                        <div class="flex items-center gap-2 flex-wrap">
                            <h3 class="font-semibold text-gray-900 text-sm">{{ $a->title }}</h3>
                            <span class="text-xs px-1.5 py-0.5 rounded-full bg-{{ $a->categoryColor() }}-100 text-{{ $a->categoryColor() }}-700">
                                {{ $a->categoryLabel() }}
                            </span>
                            @if($a->priority !== 'normal')
                            <span class="text-xs px-1.5 py-0.5 rounded-full bg-{{ $a->priorityColor() }}-100 text-{{ $a->priorityColor() }}-700 font-medium">
                                {{ $a->priorityLabel() }}
                            </span>
                            @endif
                        </div>
                        @if($isManager)
                        <div class="flex gap-1 shrink-0">
                            <button @click="open = true; editId = {{ $a->id }}; form = {
                                    title: '{{ addslashes($a->title) }}',
                                    body: {{ json_encode($a->body) }},
                                    category: '{{ $a->category }}',
                                    priority: '{{ $a->priority }}',
                                    pinned: {{ $a->pinned ? 'true' : 'false' }}
                                }" class="text-gray-300 hover:text-indigo-500 p-1">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                            </button>
                        </div>
                        @endif
                    </div>
                    <p class="text-sm text-gray-600 leading-relaxed mt-1 whitespace-pre-line">{{ Str::limit($a->body, 300) }}</p>
                    <p class="text-xs text-gray-400 mt-2">{{ $a->author?->name }} · {{ $a->created_at->diffForHumans() }}</p>
                </div>
            </div>
        </div>
        @endif
        @empty
        <div class="bg-white rounded-xl border border-gray-100 p-12 text-center">
            <div class="text-5xl mb-3">📢</div>
            <p class="text-gray-400 text-sm">Nenhum comunicado encontrado.</p>
            @if($isManager)
            <button x-data @click="$dispatch('open-announcement-form')"
                    class="mt-3 text-sm text-indigo-600 hover:underline">
                Publicar primeiro comunicado →
            </button>
            @endif
        </div>
        @endforelse

        {{ $announcements->links() }}
    </div>

    {{-- Sidebar: quick stats --}}
    <div class="space-y-4">
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-4">Resumo</h3>
            @foreach(\App\Models\Announcement::categories() as $key => $label)
            @php $count = \App\Models\Announcement::where('condo_id',$condo->id)->where('category',$key)->count(); @endphp
            @if($count > 0)
            <div class="flex items-center justify-between py-1.5">
                <span class="text-sm text-gray-600">{{ $label }}</span>
                <span class="text-sm font-semibold text-gray-900">{{ $count }}</span>
            </div>
            @endif
            @endforeach
        </div>

        @if($isManager)
        <div class="bg-indigo-50 rounded-xl border border-indigo-100 p-4 text-sm text-indigo-700">
            <p class="font-medium mb-1">Dicas de uso</p>
            <ul class="space-y-1 text-xs text-indigo-600">
                <li>• Use <strong>Urgente</strong> para situações que requerem atenção imediata.</li>
                <li>• <strong>Fixe</strong> comunicados importantes para ficarem no topo.</li>
                <li>• Todos os moradores veem os comunicados ao acessar o portal.</li>
            </ul>
        </div>
        @endif
    </div>

</div>

{{-- Slide-over form --}}
<div x-show="open" x-cloak class="fixed inset-0 z-50 flex justify-end">
    <div class="absolute inset-0 bg-black/20" @click="open = false"></div>
    <div class="relative w-full max-w-lg bg-white shadow-2xl flex flex-col h-full">
        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
            <h2 class="text-base font-semibold text-gray-900" x-text="editId ? 'Editar comunicado' : 'Novo comunicado'"></h2>
            <button @click="open = false" class="text-gray-400 hover:text-gray-700">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
        <div class="p-6 flex-1 overflow-y-auto space-y-4">

            {{-- Create --}}
            <form x-show="!editId" method="POST" action="{{ route('announcements.store', $condo->slug) }}" class="space-y-4">
                @csrf
                @include('app.announcements._form')
                <button type="submit" class="w-full rounded-lg py-2.5 text-sm font-semibold text-white"
                        style="background: {{ $condo->primary_color }}">Publicar</button>
            </form>

            {{-- Edit --}}
            @foreach($announcements->items() as $a)
            <form x-show="editId === {{ $a->id }}" x-cloak method="POST"
                  action="{{ route('announcements.update', [$condo->slug, $a->id]) }}" class="space-y-4">
                @csrf @method('PATCH')
                @include('app.announcements._form')
                <button type="submit" class="w-full rounded-lg py-2.5 text-sm font-semibold text-white"
                        style="background: {{ $condo->primary_color }}">Salvar</button>
            </form>
            <div x-show="editId === {{ $a->id }}" x-cloak>
                <form method="POST" action="{{ route('announcements.destroy', [$condo->slug, $a->id]) }}"
                      onsubmit="return confirm('Remover este comunicado?')">
                    @csrf @method('DELETE')
                    <button class="w-full mt-2 rounded-lg py-2 text-xs text-red-500 hover:bg-red-50 border border-red-100">Remover comunicado</button>
                </form>
            </div>
            @endforeach
            @foreach($pinned as $a)
            <form x-show="editId === {{ $a->id }}" x-cloak method="POST"
                  action="{{ route('announcements.update', [$condo->slug, $a->id]) }}" class="space-y-4">
                @csrf @method('PATCH')
                @include('app.announcements._form')
                <button type="submit" class="w-full rounded-lg py-2.5 text-sm font-semibold text-white"
                        style="background: {{ $condo->primary_color }}">Salvar</button>
            </form>
            @endforeach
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
