<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold">Registrar solicitud</h2></x-slot>
    <div class="py-6 max-w-3xl mx-auto px-4">
        @if($errors->any())<div class="mb-4 p-3 bg-red-100 text-red-800 rounded">{{ $errors->first() }}</div>@endif
        <form method="POST" action="{{ route('solicitudes.store') }}" enctype="multipart/form-data" class="bg-white shadow rounded p-6 space-y-4">
            @csrf
            <h3 class="font-semibold">Datos del solicitante</h3>
            <div class="grid grid-cols-2 gap-4">
                <input name="nombre" value="{{ old('nombre') }}" placeholder="Nombre completo *" class="border rounded p-2 col-span-2" required>
                <input name="telefono" value="{{ old('telefono') }}" placeholder="Teléfono" class="border rounded p-2">
                <input name="correo" value="{{ old('correo') }}" placeholder="Correo electrónico" class="border rounded p-2">
                <input name="colonia" value="{{ old('colonia') }}" placeholder="Colonia" class="border rounded p-2 col-span-2">
            </div>
            <h3 class="font-semibold pt-2">Datos de la solicitud</h3>
            <input name="asunto" value="{{ old('asunto') }}" placeholder="Asunto *" class="border rounded p-2 w-full" required>
            <textarea name="descripcion" rows="4" placeholder="Descripción" class="border rounded p-2 w-full">{{ old('descripcion') }}</textarea>
            <div class="grid grid-cols-2 gap-4">
                <input name="dependencia_origen" value="{{ old('dependencia_origen') }}" placeholder="Dependencia de origen" class="border rounded p-2">
                <select name="tipo_asunto_id" class="border rounded p-2">
                    <option value="">Tipo de asunto</option>
                    @foreach($tipos as $t)<option value="{{ $t->id }}">{{ $t->nombre }}</option>@endforeach
                </select>
            </div>
            <h3 class="font-semibold pt-2">Revisión inicial</h3>
            <label class="flex gap-2"><input type="checkbox" name="doc_legible" value="1" checked> Documento legible</label>
            <label class="flex gap-2"><input type="checkbox" name="doc_completo" value="1" checked> Documentación completa</label>
            <textarea name="observaciones_revision" rows="2" placeholder="Observaciones de la revisión" class="border rounded p-2 w-full"></textarea>
            <div>
                <label class="block text-sm mb-1">Documento digitalizado (PDF/JPG/PNG, máx. 10 MB)</label>
                <input type="file" name="documento" accept=".pdf,.jpg,.jpeg,.png">
            </div>
            <button class="px-5 py-2 bg-indigo-600 text-white rounded">Registrar y generar folio</button>
        </form>
    </div>
</x-app-layout>