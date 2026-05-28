<x-layouts::app :title="__('conductor')">
    <div class="max-w-4xl mx-auto py-8 px-4">

        {{-- Encabezado --}}
        <div class="flex items-center justify-between mb-6">
            <flux:heading size="xl">Detalle del Conductor</flux:heading>
            <flux:button variant="ghost" href="{{ route('riders.index') }}" tag="a">
                ← Volver al listado
            </flux:button>
        </div>

        {{-- Tarjeta principal --}}
        <div
            class="rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900 overflow-hidden">

            {{-- Header con foto y nombre --}}
            <div
                class="flex flex-col sm:flex-row items-center gap-6 px-6 py-8 border-b border-zinc-100 dark:border-zinc-800 dark:bg-zinc-800/50">

                {{-- Avatar --}}
                <div class="shrink-0">
                    @if ($rider->foto)
                        <img src="{{ asset('storage/' . $rider->foto) }}" alt="{{ $rider->nombre_corto }}"
                            class="w-24 h-24 rounded-full object-cover ring-4 ring-white dark:ring-zinc-700 shadow" />
                    @else
                        <div
                            class="w-24 h-24 rounded-full bg-zinc-200 dark:bg-zinc-700 ring-4 ring-white dark:ring-zinc-600 shadow flex items-center justify-center">
                            <span class="text-3xl font-bold text-zinc-500 dark:text-zinc-400">
                                {{ strtoupper(substr($rider->primer_nombre, 0, 1)) }}{{ strtoupper(substr($rider->primer_apellido, 0, 1)) }}
                            </span>
                        </div>
                    @endif
                </div>

                {{-- Nombre y badges --}}
                <div class="text-center sm:text-left">
                    <h2 class="text-2xl font-bold text-zinc-900 dark:text-white">
                        {{ $rider->nombre_completo }}
                    </h2>
                    <p class="text-sm text-zinc-500 dark:text-zinc-400 mb-3">
                        {{ $rider->email }} · #{{ $rider->id }}
                    </p>
                    <div class="flex flex-wrap justify-center sm:justify-start gap-2">
                        <span @class([
                            'inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium',
                            'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' =>
                                $rider->activo,
                            'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' => !$rider->activo,
                        ])>
                            {{ $rider->activo ? 'Activo' : 'Inactivo' }}
                        </span>
                        <span @class([
                            'inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium',
                            'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' =>
                                $rider->efectivo,
                            'bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400' => !$rider->efectivo,
                        ])>
                            Efectivo
                        </span>
                        <span @class([
                            'inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium',
                            'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' =>
                                $rider->post_venta,
                            'bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400' => !$rider->post_venta,
                        ])>
                            Post venta
                        </span>
                    </div>
                </div>
            </div>

            {{-- Cuerpo con dos secciones --}}
            <div
                class="grid grid-cols-1 sm:grid-cols-2 divide-y sm:divide-y-0 sm:divide-x divide-zinc-100 dark:divide-zinc-800">

                {{-- Datos personales --}}
                <div class="px-6 py-6">
                    <h3 class="text-xs font-semibold uppercase tracking-wide text-zinc-400 dark:text-zinc-500 mb-4">
                        Datos personales
                    </h3>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-xs text-zinc-500 dark:text-zinc-400">Nombre completo</dt>
                            <dd class="text-sm font-medium text-zinc-900 dark:text-white">{{ $rider->nombre_completo }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs text-zinc-500 dark:text-zinc-400">Documento de identidad</dt>
                            <dd class="text-sm font-medium text-zinc-900 dark:text-white">
                                {{ $rider->documento_identidad }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-zinc-500 dark:text-zinc-400">Nacionalidad</dt>
                            <dd class="text-sm font-medium text-zinc-900 dark:text-white">{{ $rider->nacionalidad }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs text-zinc-500 dark:text-zinc-400">Fecha de nacimiento</dt>
                            <dd class="text-sm font-medium text-zinc-900 dark:text-white">
                                {{ $rider->fecha_nacimiento->format('d/m/Y') }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs text-zinc-500 dark:text-zinc-400">Correo electrónico</dt>
                            <dd class="text-sm font-medium text-zinc-900 dark:text-white">
                                <a href="mailto:{{ $rider->email }}"
                                    class="text-blue-600 hover:underline dark:text-blue-400">
                                    {{ $rider->email }}
                                </a>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs text-zinc-500 dark:text-zinc-400">Registrado el</dt>
                            <dd class="text-sm font-medium text-zinc-900 dark:text-white">
                                {{ $rider->created_at->format('d/m/Y H:i') }}
                            </dd>
                        </div>
                    </dl>
                </div>

                {{-- Datos del vehículo --}}
                <div class="px-6 py-6">
                    <h3 class="text-xs font-semibold uppercase tracking-wide text-zinc-400 dark:text-zinc-500 mb-4">
                        Datos del vehículo
                    </h3>
                    <dl class="space-y-3">
                        <div>
                            <dt class="text-xs text-zinc-500 dark:text-zinc-400">Tipo</dt>
                            <dd class="text-sm font-medium text-zinc-900 dark:text-white capitalize">
                                {{ $rider->tipo_vehiculo }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs text-zinc-500 dark:text-zinc-400">Marca</dt>
                            <dd class="text-sm font-medium text-zinc-900 dark:text-white">{{ $rider->marca_vehiculo }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs text-zinc-500 dark:text-zinc-400">Modelo</dt>
                            <dd class="text-sm font-medium text-zinc-900 dark:text-white">{{ $rider->modelo_vehiculo }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs text-zinc-500 dark:text-zinc-400">Placa</dt>
                            <dd class="text-sm font-medium text-zinc-900 dark:text-white tracking-widest">
                                {{ $rider->placa }}</dd>
                        </div>
                    </dl>
                </div>

            </div>

            {{-- Datos bancarios --}}
            @if ($rider->banco || $rider->numero_cuenta || $rider->tipo_cuenta)
                <div class="px-6 py-6 border-t border-zinc-100 dark:border-zinc-800">
                    <h3 class="text-xs font-semibold uppercase tracking-wide text-zinc-400 dark:text-zinc-500 mb-4">
                        Datos bancarios
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <dl>
                            <dt class="text-xs text-zinc-500 dark:text-zinc-400">Banco</dt>
                            <dd class="text-sm font-medium text-zinc-900 dark:text-white">
                                {{ $rider->banco ?? '—' }}</dd>
                        </dl>
                        <dl>
                            <dt class="text-xs text-zinc-500 dark:text-zinc-400">Número de cuenta</dt>
                            <dd class="text-sm font-medium text-zinc-900 dark:text-white">
                                {{ $rider->numero_cuenta ?? '—' }}</dd>
                        </dl>
                        <dl>
                            <dt class="text-xs text-zinc-500 dark:text-zinc-400">Tipo de cuenta</dt>
                            <dd class="text-sm font-medium text-zinc-900 dark:text-white capitalize">
                                {{ $rider->tipo_cuenta ?? '—' }}</dd>
                        </dl>
                    </div>
                </div>
            @endif

            {{-- Footer con acciones --}}
            <div
                class="flex justify-end gap-3 px-6 py-4 border-t border-zinc-100 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-800/50">
                <flux:button variant="outline" href="{{ route('riders.index') }}" tag="a">
                    Volver
                </flux:button>
                <flux:button variant="outline" href="{{ route('riders.edit', $rider) }}" tag="a">
                    Editar
                </flux:button>
                <flux:button variant="danger"
                    onclick="if(confirm('¿Eliminar a {{ $rider->nombre_corto }}?')) document.getElementById('delete-{{ $rider->id }}').submit()">
                    Eliminar
                </flux:button>
            </div>

        </div>

        {{-- Form oculto para eliminar --}}
        <form id="delete-{{ $rider->id }}" action="{{ route('riders.destroy', $rider) }}" method="POST"
            class="hidden">
            @csrf
            @method('DELETE')
        </form>

    </div>
</x-layouts::app>
