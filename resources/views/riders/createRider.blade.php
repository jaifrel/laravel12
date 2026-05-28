<x-layouts::app :title="__('Dashboard')">

    <div class="max-w-4xl mx-auto py-8 px-4">

        <flux:heading size="xl" class="mb-1">Registro de conductor</flux:heading>
        <flux:subheading class="mb-8">Complete todos los campos requeridos para registrar un nuevo conductor.
        </flux:subheading>

        <form method="POST" action="{{ route('riders.store') }}" enctype="multipart/form-data">
            @csrf

            {{-- ── FOTO DE PERFIL ───────────────────────────────────────────── --}}
            <flux:card class="mb-6">
                <flux:heading size="lg" class="mb-4">Foto de perfil</flux:heading>

                <div class="flex items-center gap-6">
                    {{-- Preview --}}
                    <div class="shrink-0">
                        <div id="foto-preview"
                            class="w-20 h-20 rounded-full bg-zinc-100 dark:bg-zinc-800 border-2 border-dashed border-zinc-300 dark:border-zinc-600 flex items-center justify-center overflow-hidden">
                            <span class="text-zinc-400 text-xs text-center leading-tight px-1">Sin foto</span>
                        </div>
                    </div>

                    {{-- Input --}}
                    <flux:field>
                        <flux:label for="foto">Seleccionar imagen</flux:label>
                        <flux:input id="foto" name="foto" type="file" accept="image/*"
                            onchange="previewFoto(event)" />
                        <flux:description>JPG, PNG o WEBP. Máximo 2MB.</flux:description>
                        <flux:error name="foto" />
                    </flux:field>
                </div>

                {{-- ── DATOS PERSONALES ─────────────────────────────────────────── --}}
                <flux:card class="mb-6">
                    <flux:heading size="lg" class="mb-4">Datos personales</flux:heading>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                        <flux:field>
                            <flux:label for="primer_nombre">Primer nombre </flux:label>
                            </flux:label>
                            <flux:input id="primer_nombre" name="primer_nombre" type="text" maxlength="100"
                                placeholder="Ej: Juan" :value="old('primer_nombre')" required />
                            <flux:error name="primer_nombre" />
                        </flux:field>

                        <flux:field>
                            <flux:label for="segundo_nombre">Segundo nombre</flux:label>
                            <flux:input id="segundo_nombre" name="segundo_nombre" type="text" maxlength="100"
                                placeholder="Ej: Carlos (opcional)" :value="old('segundo_nombre')" />
                            <flux:error name="segundo_nombre" />
                        </flux:field>

                        <flux:field>
                            <flux:label for="primer_apellido">Primer apellido
                                <flux:label />
                            </flux:label>
                            <flux:input id="primer_apellido" name="primer_apellido" type="text" maxlength="100"
                                placeholder="Ej: Pérez" :value="old('primer_apellido')" required />
                            <flux:error name="primer_apellido" />
                        </flux:field>

                        <flux:field>
                            <flux:label for="segundo_apellido">Segundo apellido</flux:label>
                            <flux:input id="segundo_apellido" name="segundo_apellido" type="text" maxlength="100"
                                placeholder="Ej: García (opcional)" :value="old('segundo_apellido')" />
                            <flux:error name="segundo_apellido" />
                        </flux:field>

                        <flux:field>
                            <flux:label for="documento_identidad">Documento de identidad
                                <flux:label />
                            </flux:label>
                            <flux:input id="documento_identidad" name="documento_identidad" type="text"
                                maxlength="100" placeholder="Ej: 8-123-4567" :value="old('documento_identidad')"
                                required />
                            <flux:error name="documento_identidad" />
                        </flux:field>

                        <flux:field>
                            <flux:label for="nacionalidad">Nacionalidad
                                <flux:label />
                            </flux:label>
                            <flux:input id="nacionalidad" name="nacionalidad" type="text" maxlength="100"
                                placeholder="Ej: Panameña" :value="old('nacionalidad')" required />
                            <flux:error name="nacionalidad" />
                        </flux:field>

                        <flux:field>
                            <flux:label for="fecha_nacimiento">Fecha de nacimiento
                                <flux:label />
                            </flux:label>
                            <flux:input id="fecha_nacimiento" name="fecha_nacimiento" type="date"
                                :value="old('fecha_nacimiento')" required />
                            <flux:error name="fecha_nacimiento" />
                        </flux:field>

                        <flux:field>
                            <flux:label for="email">Correo electrónico
                                <flux:label />
                            </flux:label>
                            <flux:input id="email" name="email" type="email" maxlength="255"
                                placeholder="Ej: juan.perez@email.com" :value="old('email')" required />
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
                                <flux:label />
                            </flux:label>
                            <flux:select id="tipo_vehiculo" name="tipo_vehiculo" required>
                                <flux:select.option value="" disabled selected>Seleccione un tipo...
                                </flux:select.option>
                                <flux:select.option value="sedan" :selected="old('tipo_vehiculo') === 'sedan'">Sedán
                                </flux:select.option>
                                <flux:select.option value="moto" :selected="old('tipo_vehiculo') === 'moto'">
                                    Motocicleta</flux:select.option>
                                <flux:select.option value="camion" :selected="old('tipo_vehiculo') === 'bicicleta'">
                                    Bicicleta
                                </flux:select.option>
                            </flux:select>
                            <flux:error name="tipo_vehiculo" />
                        </flux:field>

                        <flux:field>
                            <flux:label for="marca_vehiculo">Marca
                                <flux:label />
                            </flux:label>
                            <flux:input id="marca_vehiculo" name="marca_vehiculo" type="text" maxlength="100"
                                placeholder="Ej: Toyota" :value="old('marca_vehiculo')" required />
                            <flux:error name="marca_vehiculo" />
                        </flux:field>

                        <flux:field>
                            <flux:label for="modelo_vehiculo">Modelo
                                <flux:label />
                            </flux:label>
                            <flux:input id="modelo_vehiculo" name="modelo_vehiculo" type="text" maxlength="100"
                                placeholder="Ej: Corolla 2022" :value="old('modelo_vehiculo')" required />
                            <flux:error name="modelo_vehiculo" />
                        </flux:field>

                        <flux:field>
                            <flux:label for="placa">Placa
                                <flux:label />
                            </flux:label>
                            <flux:input id="placa" name="placa" type="text" maxlength="6"
                                placeholder="Ej: ABC123" :value="old('placa')" required class="uppercase"
                                oninput="this.value = this.value.toUpperCase()" />
                            <flux:description>Máximo 6 caracteres.</flux:description>
                            <flux:error name="placa" />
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
                                placeholder="Ej: Banco General" :value="old('banco')" />
                            <flux:error name="banco" />
                        </flux:field>

                        <flux:field>
                            <flux:label for="numero_cuenta">Número de cuenta</flux:label>
                            <flux:input id="numero_cuenta" name="numero_cuenta" type="text" maxlength="100"
                                placeholder="Ej: 04-12-34567-8" :value="old('numero_cuenta')" />
                            <flux:error name="numero_cuenta" />
                        </flux:field>

                        <flux:field>
                            <flux:label for="tipo_cuenta">Tipo de cuenta</flux:label>
                            <flux:select id="tipo_cuenta" name="tipo_cuenta">
                                <flux:select.option value="">Seleccione...</flux:select.option>
                                <flux:select.option value="ahorro" :selected="old('tipo_cuenta') === 'ahorro'">
                                    Ahorro</flux:select.option>
                                <flux:select.option value="corriente" :selected="old('tipo_cuenta') === 'corriente'">
                                    Corriente</flux:select.option>
                            </flux:select>
                            <flux:error name="tipo_cuenta" />
                        </flux:field>

                    </div>
                </flux:card>

                {{-- ── ESTADO Y PERMISOS ────────────────────────────────────────── --}}
                <flux:card class="mb-8">
                    <flux:heading size="lg" class="mb-4">Estado y permisos</flux:heading>

                    <div class="flex flex-col gap-4">

                        <flux:field variant="inline">
                            <flux:checkbox id="activo" name="activo" value="1"
                                :checked="old('activo', true)" />
                            <div>
                                <flux:label for="activo">Activo</flux:label>
                                <flux:description>El conductor puede operar en la plataforma.</flux:description>
                            </div>
                        </flux:field>

                        <flux:field variant="inline">
                            <flux:checkbox id="efectivo" name="efectivo" value="1"
                                :checked="old('efectivo', true)" />
                            <div>
                                <flux:label for="efectivo">Efectivo</flux:label>
                                <flux:description>El conductor acepta pagos en efectivo.</flux:description>
                            </div>
                        </flux:field>

                        <flux:field variant="inline">
                            <flux:checkbox id="post_venta" name="post_venta" value="1"
                                :checked="old('post_venta', true)" />
                            <div>
                                <flux:label for="post_venta">Post venta</flux:label>
                                <flux:description>El conductor participa en servicios de post venta.</flux:description>
                            </div>
                        </flux:field>

                    </div>
                </flux:card>

                {{-- ── ACCIONES ─────────────────────────────────────────────────── --}}
                <div class="flex justify-end gap-3">
                    <flux:button variant="ghost" href="{{ route('riders.index') }}" tag="a">
                        Cancelar
                    </flux:button>
                    <flux:button type="submit" variant="primary">
                        Guardar conductor
                    </flux:button>
                </div>

        </form>
    </div>
</x-layouts::app>
