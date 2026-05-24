<div class="flex items-start justify-between gap-3 p-3 bg-gray-50 rounded-xl">
    <div class="flex items-center gap-3 min-w-0">
        <div class="h-10 w-10 rounded-full flex items-center justify-center text-white text-sm font-bold shrink-0"
             style="background: {{ $condo->primary_color }}">
            {{ $resident->initials() }}
        </div>
        <div class="min-w-0">
            <p class="text-sm font-semibold text-gray-900 truncate">{{ $resident->name }}</p>
            <p class="text-xs text-gray-500 truncate">{{ $resident->email }}</p>
            @if($resident->phone)
                <p class="text-xs text-gray-400">{{ $resident->phone }}</p>
            @endif
        </div>
    </div>
    <div class="flex flex-col items-end gap-1.5 shrink-0">
        <span class="text-xs px-2 py-0.5 rounded-full bg-blue-100 text-blue-700 font-medium">{{ $roleLabel }}</span>
        <div class="flex gap-2">
            <a href="{{ route('residents.show', [$condo->slug, $resident->id]) }}"
               class="text-xs text-indigo-600 hover:underline">Ver</a>
            <form method="POST" action="{{ route('residents.remove-unit', [$condo->slug, $resident->id]) }}" class="inline">
                @csrf
                <button type="submit" onclick="return confirm('Desvincular {{ $resident->name }} desta unidade?')"
                        class="text-xs text-red-400 hover:text-red-600">Desvincular</button>
            </form>
        </div>
    </div>
</div>
