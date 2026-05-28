<x-layouts::app :title="__('Conductores')">
    <div class="max-w-7xl mx-auto py-8 px-4">

        {{-- Encabezado --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <flux:heading size="xl">riders</flux:heading>
                <flux:subheading>{{ $count_riders }} rider(es) encontrado(s).</flux:subheading>
            </div>
            <flux:button variant="primary" href="{{ route('riders.create') }}" tag="a">
                + Nuevo rider
            </flux:button>
        </div>

        {{-- Mensaje de éxito --}}
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800 dark:border-green-800 dark:bg-green-950 dark:text-green-200">
                {{ session('success') }}
            </div>
        @endif

        {{-- Filtros --}}
        <form method="GET" action="{{ route('riders.index') }}" class="mb-4">
            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">

                {{-- Búsqueda general --}}
                <div class="sm:col-span-2">
                    <flux:input
                        name="search"
                        type="search"
                        placeholder="Buscar por nombre, documento, email o ID..."
                        :value="request('search')"
                    />
                </div>

                {{-- Filtro estado --}}
                <flux:select name="estado">
                    <flux:select.option value="">Todos los estados</flux:select.option>
                    <flux:select.option value="1" :selected="request('estado') === '1'">Activo</flux:select.option>
                    <flux:select.option value="0" :selected="request('estado') === '0'">Inactivo</flux:select.option>
                </flux:select>

                {{-- Filtro tipo vehículo --}}
                <flux:select name="tipo_vehiculo">
                    <flux:select.option value="">Todos los vehículos</flux:select.option>
                    <flux:select.option value="sedan"  :selected="request('tipo_vehiculo') === 'sedan'">Sedán</flux:select.option>
                    <flux:select.option value="moto"   :selected="request('tipo_vehiculo') === 'moto'">Motocicleta</flux:select.option>
                    <flux:select.option value="bicicleta" :selected="request('tipo_vehiculo') === 'bicicleta'">Bicicleta</flux:select.option>
                </flux:select>

            </div>

            {{-- Botones filtro --}}
            <div class="flex gap-2 mt-3">
                <flux:button type="submit" variant="primary" size="sm">Filtrar</flux:button>
                <flux:button href="{{ route('riders.index') }}" tag="a" variant="ghost" size="sm">Limpiar</flux:button>
            </div>
        </form>

        {{-- Tabla --}}
        <div class="rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900 overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-zinc-50 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400 text-xs uppercase tracking-wide">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Nombre completo</th>
                        <th class="px-4 py-3">Documento</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Vehículo</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3">Registrado</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse ($riders as $rider)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-colors">

                            {{-- ID --}}
                            <td class="px-4 py-3 text-zinc-400 dark:text-zinc-500 text-xs">
                                #{{ $rider->id }}
                            </td>

                            {{-- Nombre completo --}}
                            <td class="px-4 py-3 font-medium text-zinc-900 dark:text-white">
                                {{ $rider->nombre_completo }}
                            </td>

                            {{-- Documento --}}
                            <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                {{ $rider->documento_identidad }}
                            </td>

                            {{-- Email --}}
                            <td class="px-4 py-3">
                                <a href="mailto:{{ $rider->email }}" class="text-blue-600 hover:underline dark:text-blue-400">
                                    {{ $rider->email }}
                                </a>
                            </td>

                            {{-- Vehículo --}}
                            <td class="px-4 py-3">
                                <div class="font-medium text-zinc-900 dark:text-white">
                                    {{ $rider->marca_vehiculo }} {{ $rider->modelo_vehiculo }}
                                </div>
                                <div class="text-xs text-zinc-500">
                                    {{ $rider->placa }} · {{ $rider->tipo_vehiculo }}
                                </div>
                            </td>

                            {{-- Estado --}}
                            <td class="px-4 py-3">
                                <div class="flex flex-col gap-1">
                                    <span @class([
                                        'inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium',
                                        'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' => $rider->activo,
                                        'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200'         => ! $rider->activo,
                                    ])>
                                        {{ $rider->activo ? 'Activo' : 'Inactivo' }}
                                    </span>
                                    <span @class([
                                        'inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium',
                                        'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' => $rider->efectivo,
                                        'bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400'     => ! $rider->efectivo,
                                    ])>
                                        Efectivo
                                    </span>
                                    <span @class([
                                        'inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium',
                                        'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' => $rider->post_venta,
                                        'bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400'     => ! $rider->post_venta,
                                    ])>
                                        Post venta
                                    </span>
                                </div>
                            </td>

                            {{-- Fecha de creación --}}
                            <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                <div>{{ $rider->created_at->format('d/m/Y') }}</div>
                                <div class="text-xs text-zinc-400">{{ $rider->created_at->format('H:i') }}</div>
                            </td>

                            {{-- Acciones --}}
                            <td class="px-4 py-3 text-right">
                                <div class="flex justify-end items-center gap-2">
                                    <flux:button size="sm" variant="ghost" href="{{ route('riders.show', $rider) }}" tag="a">
                                        Ver
                                    </flux:button>
                                    <flux:button size="sm" variant="ghost" href="{{ route('riders.edit', $rider) }}" tag="a">
                                        Editar
                                    </flux:button>
                                    <flux:button
                                        size="sm"
                                        variant="danger"
                                        onclick="if(confirm('¿Eliminar a {{ $rider->nombre_corto }}?')) document.getElementById('delete-{{ $rider->id }}').submit()"
                                    >
                                        Eliminar
                                    </flux:button>
                                </div>

                                <form id="delete-{{ $rider->id }}" action="{{ route('riders.destroy', $rider) }}" method="POST" class="hidden">
                                    @csrf
                                    @method('DELETE')
                                </form>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center text-zinc-500">
                                No se encontraron riders con los filtros aplicados.
                                <a href="{{ route('riders.index') }}" class="text-blue-600 hover:underline ml-1">
                                    Limpiar filtros
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{-- Paginación --}}
            @if ($riders->hasPages())
                <div class="px-4 py-3 border-t border-zinc-200 dark:border-zinc-700">
                    {{ $riders->links() }}
                </div>
            @endif
        </div>

    </div>
</x-layouts::app>
