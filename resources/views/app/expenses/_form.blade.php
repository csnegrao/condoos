@php
$cats = \App\Models\Expense::categories();
$val  = fn($field) => old($field, $form?->$field ?? '');
@endphp

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Categoria</label>
    <select name="category" required x-model="form.category"
            class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
        <option value="">Selecione...</option>
        @foreach($cats as $key => $label)
            <option value="{{ $key }}" {{ $val('category') === $key ? 'selected' : '' }}>{{ $label }}</option>
        @endforeach
    </select>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Descrição</label>
    <input type="text" name="description" x-model="form.description"
           value="{{ $val('description') }}" required maxlength="200"
           placeholder="Ex: Conserto do elevador"
           class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Valor (R$)</label>
        <input type="number" name="amount" x-model="form.amount"
               value="{{ $val('amount') }}" min="0.01" step="0.01" required
               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Data</label>
        <input type="date" name="date" x-model="form.date"
               value="{{ $val('date') }}" required
               class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Pago a <span class="text-gray-400">(opcional)</span></label>
    <input type="text" name="paid_to" x-model="form.paid_to"
           value="{{ $val('paid_to') }}" maxlength="100"
           placeholder="Ex: Empresa XYZ Ltda"
           class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Observações <span class="text-gray-400">(opcional)</span></label>
    <textarea name="notes" x-model="form.notes" rows="2" maxlength="500"
              class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-indigo-400">{{ $val('notes') }}</textarea>
</div>
