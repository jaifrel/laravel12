<x-layouts::app :title="__('Productos')">
    <div class="flex justify-between items-center mb-6">
        <flux:heading size="xl">Productos</flux:heading>
        <flux:button href="{{ route('productos.create') }}" variant="primary">
            Agregar Producto
        </flux:button>
    </div>

    <table class="w-full text-sm text-left border border-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-gray-100 text-gray-700">
            <tr>
                <th class="px-4 py-3">Imagen</th>
                <th class="px-4 py-3">Nombre</th>
                <th class="px-4 py-3">Local</th>
                <th class="px-4 py-3">Precio</th>
                <th class="px-4 py-3">Estatus</th>
                <th class="px-4 py-3">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($productos as $producto)
                <tr class="border-t border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3">
                        @if ($producto->imagen)
                            <img src="{{ asset('storage/' . $producto->imagen) }}" alt="imagen" class="w-10 h-10 object-cover rounded">
                        @else
                            <span class="text-gray-400">Sin imagen</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">{{ $producto->nombre }}</td>
                    <td class="px-4 py-3">{{ $producto->local->nombre }}</td>
                    <td class="px-4 py-3">${{ number_format($producto->precio, 2) }}</td>
                    <td class="px-4 py-3">
                        @if ($producto->estatus)
                            <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">Activo</span>
                        @else
                            <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded-full">Inactivo</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <flux:button href="{{ route('productos.show', $producto) }}" size="sm">
                                Ver
                            </flux:button>
                            <flux:button href="{{ route('productos.edit', $producto) }}" size="sm" variant="primary">
                                Editar
                            </flux:button>
                            <form action="{{ route('productos.destroy', $producto) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <flux:button type="submit" size="sm" variant="danger">
                                    Eliminar
                                </flux:button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</x-layouts::app>
