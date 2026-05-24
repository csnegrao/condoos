@extends('layouts.app')
@section('title', $user->name)
@section('page-title', $user->name)

@section('header-actions')
    <a href="{{ route('residents.index', $condo->slug) }}" class="text-sm text-gray-500 hover:text-gray-700">← Moradores</a>
@endsection

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

    {{-- Left: summary + edit + actions --}}
    <div class="space-y-4">

        {{-- Profile card --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <div class="flex flex-col items-center text-center mb-4">
                <div class="h-16 w-16 rounded-full flex items-center justify-center text-white text-xl font-bold mb-3"
                     style="background: {{ $user->is_active ? $condo->primary_color : '#9ca3af' }}">
                    {{ $user->initials() }}
                </div>
                <p class="font-semibold text-gray-900">{{ $user->name }}</p>
                <span class="text-xs px-2 py-0.5 rounded-full font-medium mt-1
                    {{ $user->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                    {{ $user->is_active ? 'Ativo' : 'Inativo' }}
                </span>
            </div>
            <div class="space-y-2 text-xs">
                @foreach([
                    ['E-mail',    $user->email],
                    ['Telefone',  $user->phone ?? '—'],
                    ['CPF',       $user->cpf ?? '—'],
                    ['Cadastro',  $user->created_at->format('d/m/Y')],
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
            <div class="flex items-center justify-between mb-3">
                <h3 class="text-sm font-semibold text-gray-900">Editar dados</h3>
                <button @click="editing = !editing" class="text-xs text-indigo-600 hover:text-indigo-800 font-medium">
                    <span x-text="editing ? 'Cancelar' : 'Editar'"></span>
                </button>
            </div>
            <form x-show="editing" x-cloak method="POST"
                  action="{{ route('residents.update', [$condo->slug, $user->id]) }}" class="space-y-3">
                @csrf @method('PATCH')
                @foreach([['name','Nome *','text',$user->name],['email','E-mail *','email',$user->email],['phone','Telefone','text',$user->phone],['cpf','CPF','text',$user->cpf]] as [$n,$l,$t,$v])
                <div>
                    <label class="block text-xs text-gray-500 mb-1">{{ $l }}</label>
                    <input type="{{ $t }}" name="{{ $n }}" value="{{ old($n,$v) }}"
                           @if(in_array($n,['name','email'])) required @endif
                           class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                @endforeach
                <div>
                    <label class="block text-xs text-gray-500 mb-1">Nova senha <span class="text-gray-400">(opcional)</span></label>
                    <input type="password" name="new_password" placeholder="Deixe em branco para manter"
                           class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500">
                </div>
                <button type="submit" class="w-full rounded-lg py-2 text-sm font-semibold text-white"
                        style="background: {{ $condo->primary_color }}">Salvar</button>
            </form>
        </div>

        {{-- Deactivate --}}
        @if($user->is_active)
        <div class="bg-white rounded-xl border border-red-100 shadow-sm p-5">
            <h3 class="text-sm font-semibold text-gray-900 mb-3">Desativar morador</h3>
            <form method="POST" action="{{ route('residents.destroy', [$condo->slug, $user->id]) }}">
                @csrf @method('DELETE')
                <button type="submit" onclick="return confirm('Desativar {{ $user->name }}? A unidade será marcada como vaga.')"
                        class="w-full rounded-lg py-2 text-sm font-medium text-red-600 border border-red-200 hover:bg-red-50">
                    Desativar morador
                </button>
            </form>
        </div>
        @endif
    </div>

    {{-- Right: unit + assign --}}
    <div class="lg:col-span-2 space-y-4">

        {{-- Current unit --}}
        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
            <h3 class="text-sm font-semibold text-gray-900 mb-4">Unidade atual</h3>

            @if($user->unit)
                <a href="{{ route('units.show', [$condo->slug, $user->unit->id]) }}"
                   class="flex items-center gap-4 p-4 bg-gray-50 rounded-xl hover:bg-gray-100 transition-colors">
                    <div class="h-12 w-12 rounded-xl flex items-center justify-center text-white font-bold"
                         style="background: {{ $condo->primary_color }}">
                        {{ substr($user->unit->number, 0, 2) }}
                    </div>
                    <div>
                        <p class="font-semibold text-gray-900">{{ $user->unit->displayName() }}</p>
                        <p class="text-xs text-gray-500">{{ $user->unit->typeLabel() }}
                            @if($user->unit->floor) · {{ $user->unit->floor }}º andar @endif
                        </p>
                        <p class="text-xs text-gray-400 mt-0.5">
                            @if($user->unit->owner_id === $user->id) Proprietário
                            @elseif($user->unit->tenant_id === $user->id) Inquilino
                            @endif
                        </p>
                    </div>
                    <svg class="h-4 w-4 text-gray-400 ml-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                    </svg>
                </a>

                <form method="POST" action="{{ route('residents.remove-unit', [$condo->slug, $user->id]) }}" class="mt-3">
                    @csrf
                    <button type="submit" onclick="return confirm('Desvincular {{ $user->name }} desta unidade?')"
                            class="text-xs text-red-500 hover:text-red-700 font-medium">
                        Desvincular da unidade
                    </button>
                </form>

            @else
                <p class="text-sm text-gray-400 mb-4">Morador sem unidade vinculada.</p>

                <form method="POST" action="{{ route('residents.assign-unit', [$condo->slug, $user->id]) }}"
                      class="space-y-3">
                    @csrf
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Unidade</label>
                            <select name="unit_id" required
                                    class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                <option value="">— Selecionar —</option>
                                @foreach($freeUnits as $u)
                                    <option value="{{ $u->id }}">
                                        {{ $u->shortName() }} — {{ $u->typeLabel() }}
                                        {{ $u->status === 'occupied' ? '(ocupada)' : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs text-gray-500 mb-1">Tipo de vínculo</label>
                            <select name="resident_role" required
                                    class="w-full rounded-lg border border-gray-200 px-3 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-indigo-500">
                                <option value="owner">Proprietário</option>
                                <option value="tenant">Inquilino</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" class="rounded-lg px-4 py-2 text-sm font-semibold text-white"
                            style="background: {{ $condo->primary_color }}">
                        Atribuir unidade
                    </button>
                </form>
            @endif
        </div>
    </div>
</div>
@endsection
