<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Título</label>
    <input type="text" name="title" x-model="form.title" required maxlength="150"
           placeholder="Ex: Manutenção do elevador"
           class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
</div>

<div class="grid grid-cols-2 gap-3">
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Categoria</label>
        <select name="category" x-model="form.category" required
                class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
            @foreach(\App\Models\Announcement::categories() as $key => $label)
                <option value="{{ $key }}">{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">Prioridade</label>
        <select name="priority" x-model="form.priority" required
                class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-400">
            @foreach(\App\Models\Announcement::priorities() as $key => $label)
                <option value="{{ $key }}">{{ $label }}</option>
            @endforeach
        </select>
    </div>
</div>

<div>
    <label class="block text-sm font-medium text-gray-700 mb-1">Conteúdo</label>
    <textarea name="body" x-model="form.body" rows="6" required maxlength="5000"
              placeholder="Texto do comunicado..."
              class="w-full rounded-lg border border-gray-200 px-3 py-2.5 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-indigo-400"></textarea>
</div>

<label class="flex items-center gap-2 cursor-pointer">
    <input type="hidden" name="pinned" value="0">
    <input type="checkbox" name="pinned" value="1" x-model="form.pinned"
           class="w-4 h-4 rounded text-indigo-600">
    <span class="text-sm text-gray-700">📌 Fixar no topo</span>
</label>
