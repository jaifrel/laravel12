<x-layouts::app :title="__('Conductores')">
    <div class="max-w-4xl mx-auto py-8 px-4">

        <flux:heading size="xl" class="mb-1">Editar Conductor</flux:heading>
        <flux:subheading class="mb-8">Modifica los datos del rider. Los campos marcados con * son obligatorios.
        </flux:subheading>

        <form method="POST" action="{{ route('riders.update', $rider) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- ── FOTO DE PERFIL ───────────────────────────────────────────── --}}
            <flux:card class="mb-6">
                <flux:heading size="lg" class="mb-4">Foto de perfil</flux:heading>

                <div class="flex items-center gap-6">
                    {{-- Preview --}}
                    <div class="shrink-0">
                        <div id="foto-preview"
                            class="w-20 h-20 rounded-full bg-zinc-100 dark:bg-zinc-800 border-2 border-dashed border-zinc-300 dark:border-zinc-600 flex items-center justify-center overflow-hidden">
                            @if ($rider->foto)
                                <img src="{{ asset('storage/' . $rider->foto) }}" class="w-full h-full object-cover" />
                            @else
                                <span class="text-zinc-400 text-xs text-center leading-tight px-1">Sin foto</span>
                            @endif
                        </div>
                    </div>

                    {{-- Input --}}
                    <flux:field>
                        <flux:label for="foto">Cambiar imagen</flux:label>
                        <flux:input id="foto" name="foto" type="file" accept="image/*"
                            onchange="previewFoto(event)" />
                        <flux:description>JPG, PNG o WEBP. Máximo 2MB. Deja vacío para mantener la foto actual.
                        </flux:description>
                        <flux:error name="foto" />
                    </flux:field>
                </div>
            </flux:card>

            {{-- ── DATOS PERSONALES ─────────────────────────────────────────── --}}
            <flux:card class="mb-6">
                <flux:heading size="lg" class="mb-4">Datos personales</flux:heading>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <flux:field>
                        <flux:label for="primer_nombre">Primer nombre
                            <flux />
                        </flux:label>
                        <flux:input id="primer_nombre" name="primer_nombre" type="text" maxlength="100"
                            :value="old('primer_nombre', $rider->primer_nombre)" required />
                        <flux:error name="primer_nombre" />
                    </flux:field>

                    <flux:field>
                        <flux:label for="segundo_nombre">Segundo nombre</flux:label>
                        <flux:input id="segundo_nombre" name="segundo_nombre" type="text" maxlength="100"
                            :value="old('segundo_nombre', $rider->segundo_nombre)" />
                        <flux:error name="segundo_nombre" />
                    </flux:field>

                    <flux:field>
                        <flux:label for="primer_apellido">Primer apellido
                            <flux />
                        </flux:label>
                        <flux:input id="primer_apellido" name="primer_apellido" type="text" maxlength="100"
                            :value="old('primer_apellido', $rider->primer_apellido)" required />
                        <flux:error name="primer_apellido" />
                    </flux:field>

                    <flux:field>
                        <flux:label for="segundo_apellido">Segundo apellido</flux:label>
                        <flux:input id="segundo_apellido" name="segundo_apellido" type="text" maxlength="100"
                            :value="old('segundo_apellido', $rider->segundo_apellido)" />
                        <flux:error name="segundo_apellido" />
                    </flux:field>

                    <flux:field>
                        <flux:label for="documento_identidad">Documento de identidad
                            <flux />
                        </flux:label>
                        <flux:input id="documento_identidad" name="documento_identidad" type="text" maxlength="100"
                            :value="old('documento_identidad', $rider->documento_identidad)" required />
                        <flux:error name="documento_identidad" />
                    </flux:field>

                    <flux:field>
                        <flux:label for="nacionalidad">Nacionalidad
                            <flux />
                        </flux:label>
                        <flux:input id="nacionalidad" name="nacionalidad" type="text" maxlength="100"
                            :value="old('nacionalidad', $rider->nacionalidad)" required />
                        <flux:error name="nacionalidad" />
                    </flux:field>

                    <flux:field>
                        <flux:label for="fecha_nacimiento">Fecha de nacimiento
                            <flux />
                        </flux:label>
                        <flux:input id="fecha_nacimiento" name="fecha_nacimiento" type="date"
                            :value="old('fecha_nacimiento', $rider->fecha_nacimiento?->format('Y-m-d'))" required />
                        <flux:error name="fecha_nacimiento" />
                    </flux:field>

                    <flux:field>
                        <flux:label for="email">Correo electrónico
                            <flux />
                        </flux:label>
                        <flux:input id="email" name="email" type="email" maxlength="255"
                            :value="old('email', $rider->email)" required />
                        <flux:error name="email" />
                    </flux:field>

                </div>
            </flux:card>

            {{-- ── DATOS DEL VEHÍCULO ───────────────────────────────────────── --}}
            <flux:card class="mb-6">
                <flux:heading size="lg" class="mb-4">Datos del vehículo</flux:heading>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <flux:field>
                        <flux:label for="tipo_vehiculo">Tipo de vehículo
                            <flux />
                        </flux:label>
                        <flux:select id="tipo_vehiculo" name="tipo_vehiculo" required>
                            <flux:select.option value="" disabled>Seleccione un tipo...</flux:select.option>
                            <flux:select.option value="sedan"
                                :selected="old('tipo_vehiculo', $rider->tipo_vehiculo) === 'sedan'">Sedán
                            </flux:select.option>
                            <flux:select.option value="suv"
                                :selected="old('tipo_vehiculo', $rider->tipo_vehiculo) === 'suv'">SUV
                            </flux:select.option>
                            <flux:select.option value="pickup"
                                :selected="old('tipo_vehiculo', $rider->tipo_vehiculo) === 'pickup'">Pick-up
                            </flux:select.option>
                            <flux:select.option value="van"
                                :selected="old('tipo_vehiculo', $rider->tipo_vehiculo) === 'van'">Van
                            </flux:select.option>
                            <flux:select.option value="moto"
                                :selected="old('tipo_vehiculo', $rider->tipo_vehiculo) === 'moto'">Motocicleta
                            </flux:select.option>
                            <flux:select.option value="camion"
                                :selected="old('tipo_vehiculo', $rider->tipo_vehiculo) === 'camion'">Camión
                            </flux:select.option>
                        </flux:select>
                        <flux:error name="tipo_vehiculo" />
                    </flux:field>

                    <flux:field>
                        <flux:label for="marca_vehiculo">Marca
                            <flux />
                        </flux:label>
                        <flux:input id="marca_vehiculo" name="marca_vehiculo" type="text" maxlength="100"
                            :value="old('marca_vehiculo', $rider->marca_vehiculo)" required />
                        <flux:error name="marca_vehiculo" />
                    </flux:field>

                    <flux:field>
                        <flux:label for="modelo_vehiculo">Modelo
                            <flux />
                        </flux:label>
                        <flux:input id="modelo_vehiculo" name="modelo_vehiculo" type="text" maxlength="100"
                            :value="old('modelo_vehiculo', $rider->modelo_vehiculo)" required />
                        <flux:error name="modelo_vehiculo" />
                    </flux:field>

                    <flux:field>
                        <flux:label for="placa">Placa
                            <flux />
                        </flux:label>
                        <flux:input id="placa" name="placa" type="text" maxlength="6"
                            :value="old('placa', $rider->placa)" required class="uppercase"
                            oninput="this.value = this.value.toUpperCase()" />
                        <flux:description>Máximo 6 caracteres.</flux:description>
                        <flux:error name="placa" />
                    </flux:field>

                </div>
            </flux:card>

            {{-- ── ESTADO Y PERMISOS ────────────────────────────────────────── --}}
            <flux:card class="mb-6">
                <flux:heading size="lg" class="mb-4">Estado y permisos</flux:heading>

                <div class="flex flex-col gap-4">

                    <flux:field variant="inline">
                        <flux:checkbox id="activo" name="activo" value="1"
                            :checked="old('activo', $rider->activo)" />
                        <div>
                            <flux:label for="activo">Activo</flux:label>
                            <flux:description>El rider puede operar en la plataforma.</flux:description>
                        </div>
                    </flux:field>

                    <flux:field variant="inline">
                        <flux:checkbox id="efectivo" name="efectivo" value="1"
                            :checked="old('efectivo', $rider->efectivo)" />
                        <div>
                            <flux:label for="efectivo">Efectivo</flux:label>
                            <flux:description>El rider acepta pagos en efectivo.</flux:description>
                        </div>
                    </flux:field>

                    <flux:field variant="inline">
                        <flux:checkbox id="post_venta" name="post_venta" value="1"
                            :checked="old('post_venta', $rider->post_venta)" />
                        <div>
                            <flux:label for="post_venta">Post venta</flux:label>
                            <flux:description>El rider participa en servicios de post venta.</flux:description>
                        </div>
                    </flux:field>

                </div>
            </flux:card>

            {{-- ── DATOS BANCARIOS ──────────────────────────────────────────── --}}
            <flux:card class="mb-8">
                <flux:heading size="lg" class="mb-4">Datos bancarios</flux:heading>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                    <flux:field>
                        <flux:label for="banco">Banco</flux:label>
                        <flux:input id="banco" name="banco" type="text" maxlength="100"
                            placeholder="Ej: Banco General" :value="old('banco', $rider->banco)" />
                        <flux:error name="banco" />
                    </flux:field>

                    <flux:field>
                        <flux:label for="numero_cuenta">Número de cuenta</flux:label>
                        <flux:input id="numero_cuenta" name="numero_cuenta" type="text" maxlength="100"
                            placeholder="Ej: 04-12-34567-8" :value="old('numero_cuenta', $rider->numero_cuenta)" />
                        <flux:error name="numero_cuenta" />
                    </flux:field>

                    <flux:field>
                        <flux:label for="tipo_cuenta">Tipo de cuenta</flux:label>
                        <flux:select id="tipo_cuenta" name="tipo_cuenta">
                            <flux:select.option value="">Seleccione...</flux:select.option>
                            <flux:select.option value="ahorro"
                                :selected="old('tipo_cuenta', $rider->tipo_cuenta) === 'ahorro'">Ahorro
                            </flux:select.option>
                            <flux:select.option value="corriente"
                                :selected="old('tipo_cuenta', $rider->tipo_cuenta) === 'corriente'">Corriente
                            </flux:select.option>
                        </flux:select>
                        <flux:error name="tipo_cuenta" />
                    </flux:field>

                </div>
            </flux:card>

            {{-- ── CONTRASEÑA ──────────────────────────────────────────────── --}}
            <flux:card class="mb-8">
                <flux:heading size="lg" class="mb-4">Contraseña de acceso</flux:heading>
                <flux:subheading class="mb-4">Deja vacío para mantener la contraseña actual.</flux:subheading>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                    <flux:field>
                        <flux:label for="password">Nueva contraseña</flux:label>
                        <flux:input id="password" name="password" type="password" minlength="8"
                            placeholder="Mínimo 8 caracteres" />
                        <flux:error name="password" />
                    </flux:field>

                    <flux:field>
                        <flux:label for="password_confirmation">Confirmar contraseña</flux:label>
                        <flux:input id="password_confirmation" name="password_confirmation" type="password"
                            placeholder="Repite la contraseña" />
                    </flux:field>

                </div>
            </flux:card>

            {{-- ── ACCIONES ─────────────────────────────────────────────────── --}}
            <div class="flex justify-end gap-3">
                <flux:button variant="ghost" href="{{ route('riders.index') }}" tag="a">
                    Cancelar
                </flux:button>
                <flux:button type="submit" variant="primary">
                    Guardar cambios
                </flux:button>
            </div>

        </form>
    </div>

    <script>
        function previewFoto(event) {
            const file = event.target.files[0];
            if (!file) return;

            const reader = new FileReader();
            reader.onload = function(e) {
                const preview = document.getElementById('foto-preview');
                preview.innerHTML = `<img src="${e.target.result}" class="w-full h-full object-cover" />`;
            };
            reader.readAsDataURL(file);
        }
    </script>
</x-layouts::app>
