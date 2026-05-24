@php $days = ['Dom','Seg','Ter','Qua','Qui','Sex','Sáb']; @endphp

{{-- Icon picker --}}
<div>
    <label class="block text-sm font-medium text-gray-700 mb-2">Ícone</label>
    <div class="flex flex-wrap gap-2">
        @foreach(\App\Models\CommonArea::icons() as $ico)
        <label class="cursor-pointer">
            <input type="radio" name="icon" value="{{ $ico }}" x-model="form.icon" class="sr-only">
            <span class="text-2xl block w-10 h-10 flex items-center justify-center rounded-xl border-2 transition-colors"
                  :class="form.icon === '{{ $ico }}' ? 'border-indigo-500 bg-indigo-50' : 'border-transparent hover:border-gray-200'">
                {{ $ico }}
            </span>
        </label>
        @endforeach
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Nome da área</label>
    <input type="text" name="name" x-model="form.name" required maxlength="80"
           placeholder="Ex: Salão de Festas"
           class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Descrição <span class="text-gray-400">(opcional)</span></label>
    <textarea name="description" x-model="form.description" rows="2" maxlength="500"
              class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-indigo-400"></textarea>
</div>

<div class="grid grid-cols-2 gap-3">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Abre</label>
        <input type="time" name="open_time" x-model="form.open_time"
               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Fecha</label>
        <input type="time" name="close_time" x-model="form.close_time"
               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Máx. horas/reserva</label>
        <input type="number" name="max_hours" x-model="form.max_hours" min="1" max="24"
               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Capacidade (pessoas)</label>
        <input type="number" name="capacity" x-model="form.capacity" min="0"
               placeholder="0 = sem limite"
               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-2">Dias disponíveis</label>
    <div class="flex gap-2">
        @foreach($days as $i => $d)
        <label class="cursor-pointer flex-1">
            <input type="checkbox" name="available_days[]" value="{{ $i }}"
                   x-model="form.available_days" class="sr-only">
            <span class="block text-center text-xs font-semibold py-1.5 rounded-lg border-2 transition-colors"
                  :class="form.available_days.includes({{ $i }}) ? 'border-indigo-500 bg-indigo-50 text-indigo-700' : 'border-gray-200 text-gray-400'">
                {{ $d }}
            </span>
        </label>
        @endforeach
    </div>
</div>

<div class="grid grid-cols-2 gap-3">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Taxa de reserva (R$)</label>
        <input type="number" name="fee" x-model="form.fee" min="0" step="0.01"
               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
    </div>
    <div class="flex flex-col justify-end gap-3">
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="hidden" name="requires_approval" value="0">
            <input type="checkbox" name="requires_approval" value="1"
                   x-model="form.requires_approval"
                   class="w-4 h-4 rounded text-indigo-600">
            <span class="text-sm text-gray-700">Requer aprovação</span>
        </label>
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1"
                   x-model="form.is_active"
                   class="w-4 h-4 rounded text-indigo-600">
            <span class="text-sm text-gray-700">Área ativa</span>
        </label>
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Regras de uso <span class="text-gray-400">(opcional)</span></label>
    <textarea name="rules" x-model="form.rules" rows="3" maxlength="1000"
              placeholder="Ex: Não é permitida a entrada de animais. Som até às 22h..."
              class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-indigo-400"></textarea>
</div>
