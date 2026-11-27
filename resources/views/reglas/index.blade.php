<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">Reglas de la IA (palabra clave → área)</h2>
    </x-slot>
    <div class="py-6 max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @if(session('ok'))<div class="bg-green-100 text-green-800 p-3 rounded">{{ session('ok') }}</div>@endif
        @if($errors->any())<div class="bg-red-100 text-red-800 p-3 rounded">{{ $errors->first() }}</div>@endif

        <div class="bg-white p-4 shadow sm:rounded-lg">
            <h3 class="font-semibold mb-2">Nueva regla</h3>
            <form method="POST" action="{{ route('reglas-ia.store') }}" class="grid grid-cols-12 gap-2">
                @csrf
                <input name="etiqueta" placeholder="Etiqueta" class="col-span-2 border rounded px-2 py-1" required>
                <input name="siglas" placeholder="Siglas (SPM,CFE)" class="col-span-2 border rounded px-2 py-1" required>
                <input name="palabras" placeholder="Palabras clave separadas por coma" class="col-span-6 border rounded px-2 py-1" required>
                <label class="col-span-1 text-sm"><input type="checkbox" name="activa" value="1" checked> Activa</label>
                <button class="col-span-1 bg-indigo-600 text-white rounded px-2 py-1">Agregar</button>
            </form>
        </div>

        <div class="bg-white p-4 shadow sm:rounded-lg space-y-2">
            @foreach($reglas as $r)
                <div class="grid grid-cols-12 gap-2 items-start border-b pb-2">
                    <form method="POST" action="{{ route('reglas-ia.update', $r) }}" class="contents">
                        @csrf @method('PUT')
                        <input name="etiqueta" value="{{ $r->etiqueta }}" class="col-span-2 border rounded px-2 py-1">
                        <input name="siglas" value="{{ $r->siglas }}" class="col-span-2 border rounded px-2 py-1">
                        <textarea name="palabras" rows="2" class="col-span-5 border rounded px-2 py-1">{{ $r->palabras }}</textarea>
                        <label class="col-span-1 text-sm"><input type="checkbox" name="activa" value="1" @checked($r->activa)> Activa</label>
                        <button class="col-span-1 bg-green-600 text-white rounded px-2 py-1">Guardar</button>
                    </form>
                    <form method="POST" action="{{ route('reglas-ia.destroy', $r) }}" class="col-span-1" onsubmit="return confirm('¿Eliminar regla?')">
                        @csrf @method('DELETE')
                        <button class="bg-red-600 text-white rounded px-2 py-1">X</button>
                    </form>
                </div>
            @endforeach
        </div>
    </div>
</x-app-layout>