<x-layouts::app :title="__('Pedido #' . $pedido->id)">
    <div class="max-w-4xl mx-auto py-8 px-4">

        {{-- Encabezado --}}
        <div class="flex items-center justify-between mb-6">
            <div>
                <flux:heading size="xl">Pedido #{{ $pedido->id }}</flux:heading>
                <flux:subheading>{{ $pedido->created_at->format('d/m/Y H:i') }}</flux:subheading>
            </div>
            <flux:button href="{{ route('pedidos.index') }}" tag="a" variant="ghost">
                ← Volver
            </flux:button>
        </div>

        {{-- Mensaje de éxito --}}
        @if (session('success'))
            <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-green-800">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- Info del cliente --}}
            <div class="rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900 p-5">
                <h3 class="font-bold text-zinc-900 dark:text-white mb-4">Cliente</h3>
                <div class="space-y-2 text-sm text-zinc-600 dark:text-zinc-400">
                    <div><span class="font-medium">Nombre:</span> {{ $pedido->cliente->nombre }}</div>
                    <div><span class="font-medium">Correo:</span> {{ $pedido->cliente->correo }}</div>
                    <div><span class="font-medium">Teléfono:</span> {{ $pedido->cliente->telefono }}</div>
                    <div><span class="font-medium">Dirección:</span> {{ $pedido->direccion->direccion }}</div>
                </div>
            </div>

            {{-- Info del local --}}
            <div class="rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900 p-5">
                <h3 class="font-bold text-zinc-900 dark:text-white mb-4">Local</h3>
                <div class="space-y-2 text-sm text-zinc-600 dark:text-zinc-400">
                    <div><span class="font-medium">Nombre:</span> {{ $pedido->local->nombre }}</div>
                    <div><span class="font-medium">Dirección:</span> {{ $pedido->local->direccion }}</div>
                    <div><span class="font-medium">Teléfono:</span> {{ $pedido->local->telefono }}</div>
                    <div class="mt-3 p-3 bg-zinc-50 dark:bg-zinc-800 rounded-lg text-sm">
                        <span class="font-medium">Método de pago:</span>
                        <span @class([
                            'ml-2 px-2 py-1 rounded-full text-xs font-medium',
                            'bg-green-100 text-green-800' => $pedido->metodo_pago === 'efectivo',
                            'bg-blue-100 text-blue-800' => $pedido->metodo_pago === 'online',
                            'bg-purple-100 text-purple-800' => $pedido->metodo_pago === 'post',
                        ])>
                            {{ strtoupper($pedido->metodo_pago) }}
                        </span>
                    </div>
                </div>
            </div>

            {{-- Productos --}}
            <div
                class="rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900 p-5 md:col-span-2">
                <h3 class="font-bold text-zinc-900 dark:text-white mb-4">Productos</h3>
                <table class="w-full text-sm">
                    <thead class="text-zinc-500 text-xs uppercase border-b">
                        <tr>
                            <th class="pb-2 text-left">Producto</th>
                            <th class="pb-2 text-center">Cantidad</th>
                            <th class="pb-2 text-right">Precio</th>
                            <th class="pb-2 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-zinc-100">
                        @foreach ($pedido->productos as $item)
                            <tr>
                                <td class="py-2">{{ $item->producto->nombre }}</td>
                                <td class="py-2 text-center">{{ $item->cantidad }}</td>
                                <td class="py-2 text-right">${{ number_format($item->precio_unitario, 2) }}</td>
                                <td class="py-2 text-right font-medium">${{ number_format($item->subtotal, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="pt-3 text-right font-bold">Total</td>
                            <td class="pt-3 text-right font-bold text-lg">${{ number_format($pedido->total, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>

                @if ($pedido->notas)
                    <div
                        class="mt-4 p-3 bg-zinc-50 dark:bg-zinc-800 rounded-lg text-sm text-zinc-600 dark:text-zinc-400">
                        <span class="font-medium">Notas:</span> {{ $pedido->notas }}
                    </div>
                @endif
            </div>

            {{-- Asignar rider y estado --}}
            <div
                class="rounded-xl border border-zinc-200 bg-white shadow-sm dark:border-zinc-700 dark:bg-zinc-900 p-5 md:col-span-2">
                <h3 class="font-bold text-zinc-900 dark:text-white mb-4">Asignar Rider y Estado</h3>

                <form method="POST" action="{{ route('pedidos.update', $pedido) }}">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Rider</label>
                            <select name="rider_id"
                                class="w-full border border-zinc-300 rounded-lg px-3 py-2 text-sm dark:bg-zinc-800 dark:border-zinc-600 dark:text-white">
                                <option value="">Sin asignar</option>
                                @foreach ($riders as $rider)
                                    <option value="{{ $rider->id }}"
                                        {{ $pedido->rider_id == $rider->id ? 'selected' : '' }}>
                                        {{ $rider->primer_nombre }} {{ $rider->primer_apellido }} —
                                        {{ $rider->placa }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label
                                class="block text-sm font-medium text-zinc-700 dark:text-zinc-300 mb-1">Estado</label>
                            <select name="estado"
                                class="w-full border border-zinc-300 rounded-lg px-3 py-2 text-sm dark:bg-zinc-800 dark:border-zinc-600 dark:text-white">
                                <option value="pendiente" {{ $pedido->estado === 'pendiente' ? 'selected' : '' }}>
                                    Pendiente</option>
                                <option value="asignado" {{ $pedido->estado === 'asignado' ? 'selected' : '' }}>
                                    Asignado</option>
                                <option value="aceptado" {{ $pedido->estado === 'aceptado' ? 'selected' : '' }}>
                                    Aceptado</option>
                                <option value="en_camino" {{ $pedido->estado === 'en_camino' ? 'selected' : '' }}>En
                                    camino</option>
                                <option value="entregado" {{ $pedido->estado === 'entregado' ? 'selected' : '' }}>
                                    Entregado</option>
                                <option value="cancelado" {{ $pedido->estado === 'cancelado' ? 'selected' : '' }}>
                                    Cancelado</option>
                            </select>
                        </div>
                    </div>

                    <div class="mt-4">
                        <flux:button type="submit" variant="primary">Guardar cambios</flux:button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-layouts::app>
