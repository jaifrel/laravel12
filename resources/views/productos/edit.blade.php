<x-layouts::app :title="__('Editar Producto')">
    <div class="max-w-2xl">
        <flux:heading size="xl" class="mb-6">Editar Producto</flux:heading>

        <form action="{{ route('productos.update', $producto) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="flex flex-col gap-4">

                <flux:select label="Local" name="local_id" required>
                    <option value="">Seleccione un local</option>
                    @foreach ($locales as $local)
                        <option value="{{ $local->id }}" {{ old('local_id', $producto->local_id) == $local->id ? 'selected' : '' }}>
                            {{ $local->nombre }}
                        </option>
                    @endforeach
                </flux:select>

                <flux:input
                    label="Nombre"
                    name="nombre"
                    value="{{ old('nombre', $producto->nombre) }}"
                    required
                />

                <flux:input
                    label="Precio"
                    name="precio"
                    type="number"
                    step="0.01"
                    value="{{ old('precio', $producto->precio) }}"
                    required
                />

                <flux:textarea
                    label="Descripción"
                    name="descripcion"
                >{{ old('descripcion', $producto->descripcion) }}</flux:textarea>

                @if ($producto->imagen)
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Imagen actual:</p>
                        <img src="{{ asset('storage/' . $producto->imagen) }}" alt="imagen" class="w-20 h-20 object-cover rounded">
                    </div>
                @endif

                <flux:input
                    label="Nueva Imagen"
                    name="imagen"
                    type="file"
                    accept="image/*"
                />

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Categorías</label>
                    <div class="flex flex-wrap gap-3">
                        @foreach ($categorias as $categoria)
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="categorias[]" value="{{ $categoria->id }}"
                                    {{ in_array($categoria->id, old('categorias', $producto->categorias->pluck('id')->toArray())) ? 'checked' : '' }}>
                                {{ $categoria->nombre }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <flux:checkbox label="Activo" name="estatus" value="1" {{ old('estatus', $producto->estatus) ? 'checked' : '' }} />

                <div class="flex gap-2">
                    <flux:button type="submit" variant="primary">Actualizar</flux:button>
                    <flux:button href="{{ route('productos.index') }}">Cancelar</flux:button>
                </div>
            </div>
        </form>
    </div>
</x-layouts::app>
