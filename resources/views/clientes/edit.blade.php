<x-layouts::app :title="__('Editar Cliente')">
    <div class="max-w-2xl">
        <flux:heading size="xl" class="mb-6">Editar Cliente</flux:heading>

        <form action="{{ route('clientes.update', $cliente) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="flex flex-col gap-4">

                <flux:input
                    label="Nombre Completo"
                    name="nombre"
                    value="{{ old('nombre', $cliente->nombre) }}"
                    required
                />

                <flux:input
                    label="Correo"
                    name="correo"
                    type="email"
                    value="{{ old('correo', $cliente->correo) }}"
                    required
                />

                <flux:input
                    label="Teléfono"
                    name="telefono"
                    value="{{ old('telefono', $cliente->telefono) }}"
                    required
                />

                <flux:textarea
                    label="Observaciones"
                    name="observaciones"
                >{{ old('observaciones', $cliente->observaciones) }}</flux:textarea>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Direcciones</label>
                    <div id="direcciones" class="flex flex-col gap-2">
                        @foreach ($cliente->direcciones as $direccion)
                            <div class="flex gap-2">
                                <input type="text" name="direcciones[]" value="{{ $direccion->direccion }}"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                                <button type="button" onclick="this.parentElement.remove()"
                                    class="text-red-500 text-sm hover:underline">Eliminar</button>
                            </div>
                        @endforeach
                    </div>
                    <button type="button" onclick="agregarDireccion()"
                        class="mt-2 text-sm text-blue-600 hover:underline">
                        + Agregar otra dirección
                    </button>
                </div>

                <div class="flex gap-2">
                    <flux:button type="submit" variant="primary">Actualizar</flux:button>
                    <flux:button href="{{ route('clientes.index') }}">Cancelar</flux:button>
                </div>
            </div>
        </form>
    </div>

    <script>
        function agregarDireccion() {
            const container = document.getElementById('direcciones');
            const div = document.createElement('div');
            div.classList.add('flex', 'gap-2');
            div.innerHTML = `
                <input type="text" name="direcciones[]" placeholder="Dirección"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <button type="button" onclick="this.parentElement.remove()"
                    class="text-red-500 text-sm hover:underline">Eliminar</button>
            `;
            container.appendChild(div);
        }
    </script>
</x-layouts::app>
