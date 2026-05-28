<x-layouts::app :title="__('Pedidos')">
    <div class="max-w-7xl mx-auto py-8 px-4">

        {{-- Encabezado --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <flux:heading size="xl">Pedidos</flux:heading>
                <flux:subheading>{{ $count_pedidos }} pedido(s) encontrado(s).</flux:subheading>
            </div>
        </div>

        {{-- Filtros --}}
        <form method="GET" action="{{ route('pedidos.index') }}" class="mb-4">
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="sm:col-span-2">
                    <flux:input
                        name="search"
                        type="search"
                        placeholder="Buscar por nombre de cliente..."
                        :value="request('search')"
                    />
                </div>
                <flux:select name="estado">
                    <flux:select.option value="">Todos los estados</flux:select.option>
                    <flux:select.option value="pendiente"  :selected="request('estado') === 'pendiente'">Pendiente</flux:select.option>
                    <flux:select.option value="asignado"   :selected="request('estado') === 'asignado'">Asignado</flux:select.option>
                    <flux:select.option value="aceptado"   :selected="request('estado') === 'aceptado'">Aceptado</flux:select.option>
                    <flux:select.option value="en_camino"  :selected="request('estado') === 'en_camino'">En camino</flux:select.option>
                    <flux:select.option value="entregado"  :selected="request('estado') === 'entregado'">Entregado</flux:select.option>
                    <flux:select.option value="cancelado"  :selected="request('estado') === 'cancelado'">Cancelado</flux:select.option>
                </flux:select>
            </div>
            <div class="flex gap-2 mt-3">
                <flux:button type="submit" variant="primary" size="sm">Filtrar</flux:button>
                <flux:button href="{{ route('pedidos.index') }}" tag="a" variant="ghost" size="sm">Limpiar</flux:button>
            </div>
        </form>

        {{-- Tabla --}}
        <div class="rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900 overflow-hidden">
            <table class="w-full text-sm text-left">
                <thead class="bg-zinc-50 dark:bg-zinc-800 text-zinc-500 dark:text-zinc-400 text-xs uppercase tracking-wide">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Cliente</th>
                        <th class="px-4 py-3">Local</th>
                        <th class="px-4 py-3">Total</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3">Rider</th>
                        <th class="px-4 py-3">Fecha</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100 dark:divide-zinc-800">
                    @forelse ($pedidos as $pedido)
                        <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-800 transition-colors">
                            <td class="px-4 py-3 text-zinc-400 text-xs">#{{ $pedido->id }}</td>
                            <td class="px-4 py-3 font-medium text-zinc-900 dark:text-white">
                                {{ $pedido->cliente->nombre }}
                                <div class="text-xs text-zinc-400">{{ $pedido->cliente->telefono }}</div>
                            </td>
                            <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                {{ $pedido->local->nombre }}
                            </td>
                            <td class="px-4 py-3 font-bold text-zinc-900 dark:text-white">
                                ${{ number_format($pedido->total, 2) }}
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $colores = [
                                        'pendiente' => 'bg-yellow-100 text-yellow-800',
                                        'asignado'  => 'bg-blue-100 text-blue-800',
                                        'aceptado'  => 'bg-indigo-100 text-indigo-800',
                                        'en_camino' => 'bg-orange-100 text-orange-800',
                                        'entregado' => 'bg-green-100 text-green-800',
                                        'cancelado' => 'bg-red-100 text-red-800',
                                    ]
                                @endphp
                                <span class="px-2 py-1 rounded-full text-xs font-medium {{ $colores[$pedido->estado] ?? '' }}">
                                    {{ ucfirst(str_replace('_', ' ', $pedido->estado)) }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                {{ $pedido->rider?->primer_nombre }} {{ $pedido->rider?->primer_apellido }}
                                @if(!$pedido->rider)
                                    <span class="text-xs text-zinc-400">Sin asignar</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-zinc-600 dark:text-zinc-400">
                                <div>{{ $pedido->created_at->format('d/m/Y') }}</div>
                                <div class="text-xs text-zinc-400">{{ $pedido->created_at->format('H:i') }}</div>
                            </td>
                            <td class="px-4 py-3 text-right">
                                <flux:button size="sm" variant="ghost" href="{{ route('pedidos.show', $pedido) }}" tag="a">
                                    Ver
                                </flux:button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center text-zinc-500">
                                No se encontraron pedidos.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            @if ($pedidos->hasPages())
                <div class="px-4 py-3 border-t border-zinc-200 dark:border-zinc-700">
                    {{ $pedidos->links() }}
                </div>
            @endif
        </div>
    </div>
</x-layouts::app>
