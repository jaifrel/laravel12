<x-layouts::app :title="__('Editar Opción de Producto')">
    <div class="max-w-2xl">
        <flux:heading size="xl" class="mb-6">Editar Opción de Producto</flux:heading>

        <form action="{{ route('opciones-productos.update', $opcionProducto) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="flex flex-col gap-4">

                <flux:input
                    label="Nombre"
                    name="nombre"
                    value="{{ old('nombre', $opcionProducto->nombre) }}"
                    required
                />

                <div class="flex gap-6">
                    <flux:checkbox label="Obligatorio" name="obligatorio" value="1" {{ old('obligatorio', $opcionProducto->obligatorio) ? 'checked' : '' }} />
                    <flux:checkbox label="Permite múltiples" name="multiple" value="1" {{ old('multiple', $opcionProducto->multiple) ? 'checked' : '' }} />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Variantes</label>
                    <div id="variantes" class="flex flex-col gap-2">
                        @foreach ($opcionProducto->variantes as $i => $variante)
                            <div class="flex gap-2">
                                <input type="text" name="variantes[{{ $i }}][nombre]" value="{{ $variante->nombre }}"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                                <input type="number" name="variantes[{{ $i }}][precio_adicional]" value="{{ $variante->precio_adicional }}" step="0.01"
                                    class="w-40 border border-gray-300 rounded-lg px-3 py-2 text-sm">
                                <button type="button" onclick="this.parentElement.remove()"
                                    class="text-red-500 text-sm hover:underline">Eliminar</button>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" onclick="agregarVariante()"
                        class="mt-2 text-sm text-blue-600 hover:underline">
                        + Agregar variante
                    </button>
                </div>

                <div class="flex gap-2">
                    <flux:button type="submit" variant="primary">Actualizar</flux:button>
                    <flux:button href="{{ route('opciones-productos.index') }}">Cancelar</flux:button>
                </div>
            </div>
        </form>
    </div>

    <script>
        let index = {{ $opcionProducto->variantes->count() }};
        function agregarVariante() {
            const container = document.getElementById('variantes');
            const div = document.createElement('div');
            div.classList.add('flex', 'gap-2');
            div.innerHTML = `
                <input type="text" name="variantes[${index}][nombre]" placeholder="Nombre"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <input type="number" name="variantes[${index}][precio_adicional]" placeholder="Precio adicional" step="0.01" value="0"
                    class="w-40 border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <button type="button" onclick="this.parentElement.remove()"
                    class="text-red-500 text-sm hover:underline">Eliminar</button>
            `;
            container.appendChild(div);
            index++;
        }
    </script>
</x-layouts::app>
