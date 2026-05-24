@extends('layouts.app')
@section('title', $unit->displayName())
@section('page-title', $unit->displayName())

@section('header-actions')
    <a href="{{ route('units.index', $condo->slug) }}" class="text-sm text-gray-500 hover:text-gray-700">← Unidades</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- Left: info + edit --}}
    <div class="space-y-4">

        {{-- Summary card --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <div class="flex items-center gap-3 mb-4">
                <div class="h-12 w-12 rounded-xl flex items-center justify-center text-white font-bold text-lg"
                     style="background: {{ $condo->primary_color }}">
                    {{ substr($unit->number, 0, 2) }}
                </div>
                <div>
                    <p class="font-semibold text-gray-900">{{ $unit->shortName() }}</p>
                    <span class="text-xs px-2 py-0.5 rounded-full font-medium
                        bg-{{ $unit->statusColor() }}-100 text-{{ $unit->statusColor() }}-700">
                        {{ $unit->statusLabel() }}
                    </span>
                </div>
            </div>
            <div class="space-y-2 text-xs">
                @foreach([
                    ['Bloco',    $unit->block?->name ?? '—'],
                    ['Número',   $unit->number],
                    ['Andar',    $unit->floor ?? '—'],
                    ['Tipo',     $unit->typeLabel()],
                    ['Área',     $unit->area_sqm ? $unit->area_sqm . ' m²' : '—'],
                    ['Fração',   $unit->fraction],
                    ['Notas',    $unit->notes ?? '—'],
                ] as [$label, $val])
                <div class="flex justify-between gap-2">
                    <span class="text-gray-400">{{ $label }}</span>
                    <span class="text-gray-700 font-medium text-right">{{ $val }}</span>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Edit form --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5" x-data="{ editing: false }">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-gray-900">Editar unidade</h3>
                <button @click="editing = !editing" class="text-xs text-indigo-600 hover:text-indigo-800 font-medium">
                    <span x-text="editing ? 'Cancelar' : 'Editar'"></span>
                </button>
            </div>
            <form x-show="editing" x-cloak method="POST"
                  action="{{ route('units.update', [$condo->slug, $unit->id]) }}" class="space-y-3">
                @csrf @method('PATCH')
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Bloco</label>
                    <select name="block_id" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        <option value="">— Sem bloco —</option>
                        @foreach($blocks as $b)
                            <option value="{{ $b->id }}" {{ $unit->block_id == $b->id ? 'selected' : '' }}>{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                @foreach([['number','Número *','text',$unit->number],['floor','Andar','text',$unit->floor]] as [$n,$l,$t,$v])
                <div>
                    <label class="block text-xs text-gray-500 mb-1">{{ $l }}</label>
                    <input type="{{ $t }}" name="{{ $n }}" value="{{ old($n, $v) }}"
                           @if($n==='number') required @endif
                           class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                @endforeach
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Tipo</label>
                    <select name="type" class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500">
                        @foreach(['apartment'=>'Apartamento','house'=>'Casa','penthouse'=>'Cobertura','commercial'=>'Comercial'] as $v=>$l)
                            <option value="{{ $v }}" {{ $unit->type===$v?'selected':'' }}>{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                @foreach([['fraction','Fração ideal','number',$unit->fraction],['area_sqm','Área (m²)','number',$unit->area_sqm]] as [$n,$l,$t,$v])
                <div>
                    <label class="block text-xs text-gray-500 mb-1">{{ $l }}</label>
                    <input type="{{ $t }}" name="{{ $n }}" value="{{ old($n, $v) }}" step="0.0001"
                           class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                @endforeach
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Observações</label>
                    <input type="text" name="notes" value="{{ old('notes', $unit->notes) }}"
                           class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <button type="submit" class="w-full rounded-lg py-2 text-sm font-semibold text-white"
                        style="background: {{ $condo->primary_color }}">Salvar</button>
            </form>
            <p x-show="!editing" class="text-xs text-gray-400">Clique em "Editar" para modificar os dados.</p>
        </div>

        {{-- Danger zone --}}
        @if(!$unit->owner_id && !$unit->tenant_id)
        <div class="bg-white rounded-xl border border-red-100 shadow-sm p-5">
            <h3 class="text-sm font-semibold text-gray-900 mb-3">Zona de perigo</h3>
            <form method="POST" action="{{ route('units.destroy', [$condo->slug, $unit->id]) }}">
                @csrf @method('DELETE')
                <button type="submit" onclick="return confirm('Excluir esta unidade permanentemente?')"
                        class="w-full rounded-lg py-2 text-sm font-medium text-red-600 border border-red-200 hover:bg-red-50">
                    Excluir unidade
                </button>
            </form>
        </div>
        @endif
    </div>

    {{-- Right: residents --}}
    <div class="lg:col-span-2 space-y-4">

        {{-- Owner --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5"
             x-data="{ assigning: false }">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-gray-900">Proprietário</h3>
                @if(!$unit->owner)
                    <button @click="assigning = !assigning"
                            class="text-xs font-medium text-indigo-600 hover:text-indigo-800">
                        <span x-text="assigning ? 'Cancelar' : '+ Atribuir'"></span>
                    </button>
                @endif
            </div>

            @if($unit->owner)
                @include('app.units._resident_card', ['resident' => $unit->owner, 'role' => 'owner', 'roleLabel' => 'Proprietário'])
            @else
                <p class="text-sm text-gray-400 mb-3">Nenhum proprietário cadastrado.</p>
            @endif

            <form x-show="assigning" x-cloak method="POST"
                  action="{{ route('residents.assign-unit', [$condo->slug, '__ID__']) }}"
                  x-init="$el.action = $el.action"
                  class="mt-3 pt-3 border-t border-gray-100 space-y-3">
                {{-- We use a different approach: select resident + set role --}}
                @csrf
                <input type="hidden" name="resident_role" value="owner">
                <p class="text-xs text-gray-500">Selecione um morador cadastrado ou <a href="{{ route('residents.create', $condo->slug) }}?unit_id={{ $unit->id }}&role=owner" class="text-indigo-600 hover:underline">cadastre um novo</a>.</p>
            </form>

            <a x-show="assigning" x-cloak
               href="{{ route('residents.create', $condo->slug) }}?unit_id={{ $unit->id }}&role=owner"
               class="mt-3 block w-full text-center rounded-lg py-2 text-sm font-medium text-white"
               style="background: {{ $condo->primary_color }}">
                Cadastrar proprietário para esta unidade
            </a>
        </div>

        {{-- Tenant --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5"
             x-data="{ assigning: false }">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-sm font-semibold text-gray-900">Inquilino</h3>
                @if(!$unit->tenant)
                    <a href="{{ route('residents.create', $condo->slug) }}?unit_id={{ $unit->id }}&role=tenant"
                       class="text-xs font-medium text-indigo-600 hover:text-indigo-800">+ Atribuir</a>
                @endif
            </div>

            @if($unit->tenant)
                @include('app.units._resident_card', ['resident' => $unit->tenant, 'role' => 'tenant', 'roleLabel' => 'Inquilino'])
            @else
                <p class="text-sm text-gray-400">Nenhum inquilino cadastrado.</p>
            @endif
        </div>

    </div>
</div>
@endsection
