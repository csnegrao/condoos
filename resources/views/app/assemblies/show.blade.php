@extends('layouts.app')
@section('title', $assembly->title)
@section('page-title', 'Assembleia')

@section('content')

@php $user = auth()->user(); @endphp

{{-- Flash --}}
@if(session('success'))
<div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 4000)"
     class="mb-5 rounded-xl bg-green-50 border border-green-200 px-5 py-3 text-sm text-green-700 font-medium">
    ✓ {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="mb-5 rounded-xl bg-red-50 border border-red-200 px-5 py-3 text-sm text-red-600">
    {{ session('error') }}
</div>
@endif

<div class="grid lg:grid-cols-3 gap-6">

    {{-- Left: main content --}}
    <div class="lg:col-span-2 space-y-5">

        {{-- Header card --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
            <div class="flex items-start justify-between gap-4 mb-4">
                <div class="flex items-start gap-3">
                    <span class="text-3xl shrink-0">{{ $assembly->typeIcon() }}</span>
                    <div>
                        <h2 class="text-lg font-bold text-gray-900 leading-snug">{{ $assembly->title }}</h2>
                        <p class="text-sm text-gray-500 mt-1">
                            {{ $assembly->date->format('d/m/Y') }} às {{ substr($assembly->time, 0, 5) }}
                            · {{ $assembly->typeLabel() }}
                        </p>
                        @if($assembly->location)
                        <p class="text-sm text-gray-500">📍 {{ $assembly->location }}</p>
                        @endif
                        @if($assembly->quorum_percent)
                        <p class="text-xs text-gray-400 mt-0.5">Quórum: {{ $assembly->quorum_percent }}%</p>
                        @endif
                    </div>
                </div>
                <span class="shrink-0 text-xs px-2.5 py-1 rounded-full font-medium
                    bg-{{ $assembly->statusColor() }}-100 text-{{ $assembly->statusColor() }}-700">
                    {{ $assembly->statusLabel() }}
                </span>
            </div>

            @if($assembly->description)
            <p class="text-sm text-gray-600 leading-relaxed border-t border-gray-50 pt-4">{{ $assembly->description }}</p>
            @endif

            @if($assembly->isOpen())
            <div class="mt-4 flex items-center gap-2 px-4 py-2.5 bg-green-50 border border-green-200 rounded-lg">
                <div class="h-2 w-2 rounded-full bg-green-500 animate-pulse shrink-0"></div>
                <p class="text-sm text-green-700 font-medium">Votação aberta — registre seus votos abaixo</p>
            </div>
            @endif
        </div>

        {{-- Agenda items --}}
        @foreach($assembly->agendaItems as $i => $item)
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-5 py-3 bg-gray-50 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <span class="text-xs font-semibold text-gray-400">Item {{ $i + 1 }}</span>
                    <h3 class="text-sm font-semibold text-gray-900">{{ $item->title }}</h3>
                </div>
                @if($item->vote_enabled)
                <span class="text-xs px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-600 font-medium">Com votação</span>
                @else
                <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-500 font-medium">Informativo</span>
                @endif
            </div>

            <div class="p-5">
                @if($item->description)
                <p class="text-sm text-gray-600 leading-relaxed mb-4">{{ $item->description }}</p>
                @endif

                @if($item->vote_enabled)
                @php
                    $results   = $item->voteResults();
                    $myVote    = $userVotes[$item->id] ?? null;
                    $canVote   = $assembly->isOpen() && ($user->isResident() || $user->isDoorman() === false);
                    $total     = $results['total'];
                @endphp

                @if($assembly->isOpen() && !$myVote && !$user->isAdmin())
                {{-- Vote form --}}
                <form method="POST" action="{{ route('assemblies.vote', [$condo->slug, $assembly->id]) }}">
                    @csrf
                    <input type="hidden" name="agenda_item_id" value="{{ $item->id }}">
                    <p class="text-xs text-gray-500 mb-3">Registre seu voto:</p>
                    <div class="flex gap-2">
                        <button type="submit" name="vote" value="yes"
                                class="flex-1 py-2.5 rounded-lg border-2 border-green-200 text-green-700 text-sm font-semibold hover:bg-green-50 transition-colors">
                            ✓ Sim
                        </button>
                        <button type="submit" name="vote" value="no"
                                class="flex-1 py-2.5 rounded-lg border-2 border-red-200 text-red-700 text-sm font-semibold hover:bg-red-50 transition-colors">
                            ✗ Não
                        </button>
                        <button type="submit" name="vote" value="abstain"
                                class="flex-1 py-2.5 rounded-lg border-2 border-gray-200 text-gray-600 text-sm font-semibold hover:bg-gray-50 transition-colors">
                            — Abstenção
                        </button>
                    </div>
                </form>
                @elseif($myVote)
                <div class="flex items-center gap-2 text-sm text-gray-600 mb-3">
                    <span class="text-base">
                        @if($myVote === 'yes') ✓ @elseif($myVote === 'no') ✗ @else — @endif
                    </span>
                    <span>Você votou: <strong>{{ $myVote === 'yes' ? 'Sim' : ($myVote === 'no' ? 'Não' : 'Abstenção') }}</strong></span>
                </div>
                @endif

                {{-- Results bars --}}
                @if($assembly->isClosed() || $myVote || $user->isAdmin())
                <div class="space-y-2 mt-3">
                    @foreach(['yes' => ['Sim', 'green'], 'no' => ['Não', 'red'], 'abstain' => ['Abstenção', 'gray']] as $key => [$label, $color])
                    @php $count = $results[$key]; $pct = $total > 0 ? round($count / $total * 100) : 0; @endphp
                    <div>
                        <div class="flex justify-between text-xs text-gray-600 mb-1">
                            <span>{{ $label }}</span>
                            <span class="font-medium">{{ $count }} {{ $total > 0 ? "($pct%)" : '' }}</span>
                        </div>
                        <div class="h-2 bg-gray-100 rounded-full overflow-hidden">
                            <div class="h-2 rounded-full bg-{{ $color }}-400 transition-all"
                                 style="width: {{ $pct }}%"></div>
                        </div>
                    </div>
                    @endforeach
                    <div class="flex items-center justify-between pt-2 border-t border-gray-50">
                        <span class="text-xs text-gray-400">Total: {{ $total }} votos</span>
                        @if($assembly->isClosed())
                        <span class="text-xs font-bold px-2.5 py-1 rounded-full
                            {{ $item->winner() === 'yes' ? 'bg-green-100 text-green-700' : ($item->winner() === 'no' ? 'bg-red-100 text-red-700' : 'bg-gray-100 text-gray-600') }}">
                            {{ $item->winnerLabel() }}
                        </span>
                        @endif
                    </div>
                </div>
                @elseif($assembly->isOpen())
                <p class="text-xs text-gray-400 italic">Os resultados serão exibidos após o seu voto.</p>
                @endif
                @endif
            </div>
        </div>
        @endforeach

        {{-- Ata --}}
        @if($assembly->isClosed() && $assembly->minutes)
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
            <div class="px-5 py-3 bg-indigo-50 border-b border-indigo-100 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-indigo-800">📄 Ata da Assembleia</h3>
                <button onclick="copyAta()" class="text-xs text-indigo-600 hover:text-indigo-800 font-medium">
                    Copiar texto
                </button>
            </div>
            <div class="p-5">
                <pre id="ata-text" class="text-xs text-gray-700 font-mono whitespace-pre-wrap leading-relaxed bg-gray-50 rounded-lg p-4">{{ $assembly->minutes }}</pre>
            </div>
        </div>
        @endif

    </div>

    {{-- Right: actions --}}
    <div class="space-y-4">

        {{-- Stats --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Estatísticas</h3>
            <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                    <span class="text-gray-500">Itens na pauta</span>
                    <span class="font-semibold text-gray-900">{{ $assembly->agendaItems->count() }}</span>
                </div>
                <div class="flex justify-between">
                    <span class="text-gray-500">Com votação</span>
                    <span class="font-semibold text-gray-900">{{ $assembly->agendaItems->where('vote_enabled', true)->count() }}</span>
                </div>
                @if($assembly->isOpen() || $assembly->isClosed())
                <div class="flex justify-between">
                    <span class="text-gray-500">Votantes únicos</span>
                    <span class="font-semibold text-gray-900">{{ $assembly->totalVoters() }}</span>
                </div>
                @endif
                @if($assembly->opened_at)
                <div class="flex justify-between">
                    <span class="text-gray-500">Aberta em</span>
                    <span class="font-semibold text-gray-900">{{ $assembly->opened_at->format('d/m H:i') }}</span>
                </div>
                @endif
                @if($assembly->closed_at)
                <div class="flex justify-between">
                    <span class="text-gray-500">Encerrada em</span>
                    <span class="font-semibold text-gray-900">{{ $assembly->closed_at->format('d/m H:i') }}</span>
                </div>
                @endif
            </div>
        </div>

        {{-- Admin actions --}}
        @if($user->isAdmin())
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider mb-3">Gerenciar</h3>
            <div class="space-y-2">
                @if($assembly->isDraft())
                <form method="POST" action="{{ route('assemblies.open', [$condo->slug, $assembly->id]) }}">
                    @csrf
                    <button type="submit"
                            class="w-full flex items-center justify-center gap-2 py-2.5 rounded-lg bg-green-600 hover:bg-green-700 text-white text-sm font-semibold transition-colors">
                        🗳️ Abrir votação
                    </button>
                </form>
                <form method="POST" action="{{ route('assemblies.destroy', [$condo->slug, $assembly->id]) }}">
                    @csrf @method('DELETE')
                    <button type="submit" onclick="return confirm('Excluir esta assembleia?')"
                            class="w-full py-2 rounded-lg border border-red-200 text-red-600 text-xs font-medium hover:bg-red-50 transition-colors">
                        Excluir rascunho
                    </button>
                </form>
                @elseif($assembly->isOpen())
                <form method="POST" action="{{ route('assemblies.close', [$condo->slug, $assembly->id]) }}">
                    @csrf
                    <button type="submit" onclick="return confirm('Encerrar a assembleia e gerar a ata?')"
                            class="w-full flex items-center justify-center gap-2 py-2.5 rounded-lg text-white text-sm font-semibold transition-opacity hover:opacity-90"
                            style="background: {{ $condo->primary_color }}">
                        📄 Encerrar e gerar ata
                    </button>
                </form>
                @else
                <div class="text-center py-3">
                    <p class="text-xs text-gray-400">Assembleia encerrada.</p>
                    @if($assembly->minutes)
                    <p class="text-xs text-gray-400 mt-0.5">Ata disponível abaixo.</p>
                    @endif
                </div>
                @endif
            </div>
        </div>
        @endif

        <a href="{{ route('assemblies.index', $condo->slug) }}"
           class="flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700 transition-colors">
            ← Voltar às assembleias
        </a>
    </div>
</div>

<script>
function copyAta() {
    const text = document.getElementById('ata-text').innerText;
    navigator.clipboard.writeText(text).then(() => alert('Ata copiada!'));
}
</script>

@endsection
