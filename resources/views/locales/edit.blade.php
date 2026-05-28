<x-layouts::app :title="__('Editar Local')">
    <div class="max-w-2xl">
        <flux:heading size="xl" class="mb-6">Editar Local</flux:heading>

        <form action="{{ route('locales.update', $local) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="flex flex-col gap-4">

                <flux:select label="Tipo de Local" name="tipo_local_id" required>
                    <option value="">Seleccione un tipo</option>
                    @foreach ($tiposLocales as $tipo)
                        <option value="{{ $tipo->id }}" {{ old('tipo_local_id', $local->tipo_local_id) == $tipo->id ? 'selected' : '' }}>
                            {{ $tipo->nombre }}
                        </option>
                    @endforeach
                </flux:select>

                <flux:input
                    label="Nombre"
                    name="nombre"
                    value="{{ old('nombre', $local->nombre) }}"
                    required
                />

                <flux:input
                    label="Dirección"
                    name="direccion"
                    value="{{ old('direccion', $local->direccion) }}"
                    required
                />

                <flux:input
                    label="Teléfono"
                    name="telefono"
                    value="{{ old('telefono', $local->telefono) }}"
                    required
                />

                <flux:input
                    label="RUC"
                    name="ruc"
                    value="{{ old('ruc', $local->ruc) }}"
                    required
                />

                @if ($local->logo)
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Logo actual:</p>
                        <img src="{{ asset('storage/' . $local->logo) }}" alt="logo" class="w-16 h-16 object-cover rounded-full">
                    </div>
                @endif

                <flux:input
                    label="Nuevo Logo"
                    name="logo"
                    type="file"
                    accept="image/*"
                />

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Categorías</label>
                    <div class="flex flex-wrap gap-3">
                        @foreach ($categorias as $categoria)
                            <label class="flex items-center gap-2">
                                <input type="checkbox" name="categorias[]" value="{{ $categoria->id }}"
                                    {{ in_array($categoria->id, old('categorias', $local->categorias->pluck('id')->toArray())) ? 'checked' : '' }}>
                                {{ $categoria->nombre }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <flux:select label="Banco" name="banco" required>
                    <option value="">Seleccione un banco</option>
                    <option value="Banco Nacional" {{ old('banco', $local->banco) == 'Banco Nacional' ? 'selected' : '' }}>Banco Nacional</option>
                    <option value="Banistmo" {{ old('banco', $local->banco) == 'Banistmo' ? 'selected' : '' }}>Banistmo</option>
                    <option value="BAC" {{ old('banco', $local->banco) == 'BAC' ? 'selected' : '' }}>BAC</option>
                    <option value="Banco General" {{ old('banco', $local->banco) == 'Banco General' ? 'selected' : '' }}>Banco General</option>
                    <option value="Caja de Ahorros" {{ old('banco', $local->banco) == 'Caja de Ahorros' ? 'selected' : '' }}>Caja de Ahorros</option>
                </flux:select>

                <flux:input
                    label="Cuenta Bancaria"
                    name="cuenta_bancaria"
                    value="{{ old('cuenta_bancaria', $local->cuenta_bancaria) }}"
                    required
                />

                <flux:select label="Tipo de Cuenta" name="tipo_cuenta" required>
                    <option value="ahorro" {{ old('tipo_cuenta', $local->tipo_cuenta) == 'ahorro' ? 'selected' : '' }}>Ahorro</option>
                    <option value="corriente" {{ old('tipo_cuenta', $local->tipo_cuenta) == 'corriente' ? 'selected' : '' }}>Corriente</option>
                </flux:select>

                <flux:checkbox label="Activo" name="estatus" value="1" {{ old('estatus', $local->estatus) ? 'checked' : '' }} />

                <div class="flex gap-2">
                    <flux:button type="submit" variant="primary">Actualizar</flux:button>
                    <flux:button href="{{ route('locales.index') }}">Cancelar</flux:button>
                </div>
            </div>
        </form>
    </div>
</x-layouts::app>
