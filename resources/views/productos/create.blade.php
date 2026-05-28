<x-layouts::app :title="__('Crear Producto')">
    <div class="max-w-2xl">
        <flux:heading size="xl" class="mb-6">Crear Producto</flux:heading>

        <form action="{{ route('productos.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="flex flex-col gap-4">

                <flux:select label="Local" name="local_id" required>
                    <option value="">Seleccione un local</option>
                    @foreach ($locales as $local)
                        <option value="{{ $local->id }}" {{ old('local_id') == $local->id ? 'selected' : '' }}>
                            {{ $local->nombre }}
                        </option>
                    @endforeach
                </flux:select>

                <flux:input
                    label="Nombre"
                    name="nombre"
                    value="{{ old('nombre') }}"
                    required
                />

                <flux:input
                    label="Precio"
                    name="precio"
                    type="number"
                    step="0.01"
                    value="{{ old('precio') }}"
                    required
                />

                <flux:textarea
                    label="Descripción"
                    name="descripcion"
                >{{ old('descripcion') }}</flux:textarea>

                <flux:input
                    label="Imagen"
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
                                    {{ in_array($categoria->id, old('categorias', [])) ? 'checked' : '' }}>
                                {{ $categoria->nombre }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <flux:checkbox label="Activo" name="estatus" value="1" {{ old('estatus', '1') ? 'checked' : '' }} />

                <div class="flex gap-2">
                    <flux:button type="submit" variant="primary">Guardar</flux:button>
                    <flux:button href="{{ route('productos.index') }}">Cancelar</flux:button>
                </div>
            </div>
        </form>
    </div>
</x-layouts::app>
