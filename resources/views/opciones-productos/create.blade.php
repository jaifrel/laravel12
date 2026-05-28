<x-layouts::app :title="__('Crear Opción de Producto')">
    <div class="max-w-2xl">
        <flux:heading size="xl" class="mb-6">Crear Opción de Producto</flux:heading>

        <form action="{{ route('opciones-productos.store') }}" method="POST">
            @csrf
            <div class="flex flex-col gap-4">

                <flux:input
                    label="Nombre"
                    name="nombre"
                    value="{{ old('nombre') }}"
                    placeholder="Ej: Elige tu bebida"
                    required
                />

                <div class="flex gap-6">
                    <flux:checkbox label="Obligatorio" name="obligatorio" value="1" {{ old('obligatorio') ? 'checked' : '' }} />
                    <flux:checkbox label="Permite múltiples" name="multiple" value="1" {{ old('multiple') ? 'checked' : '' }} />
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Variantes</label>
                    <div id="variantes" class="flex flex-col gap-2">
                        <div class="flex gap-2">
                            <input type="text" name="variantes[0][nombre]" placeholder="Nombre (ej: Coca Cola)"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                            <input type="number" name="variantes[0][precio_adicional]" placeholder="Precio adicional" step="0.01" value="0"
                                class="w-40 border border-gray-300 rounded-lg px-3 py-2 text-sm">
                        </div>
                    </div>
                    <button type="button" onclick="agregarVariante()"
                        class="mt-2 text-sm text-blue-600 hover:underline">
                        + Agregar variante
                    </button>
                </div>

                <div class="flex gap-2">
                    <flux:button type="submit" variant="primary">Guardar</flux:button>
                    <flux:button href="{{ route('opciones-productos.index') }}">Cancelar</flux:button>
                </div>
            </div>
        </form>
    </div>

    <script>
        let index = 1;
        function agregarVariante() {
            const container = document.getElementById('variantes');
            const div = document.createElement('div');
            div.classList.add('flex', 'gap-2');
            div.innerHTML = `
                <input type="text" name="variantes[${index}][nombre]" placeholder="Nombre (ej: Sprite)"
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
