<x-layouts::app :title="__('Ver Producto')">
    <div class="max-w-2xl">
        <div class="flex justify-between items-center mb-6">
            <flux:heading size="xl">{{ $producto->nombre }}</flux:heading>
            <div class="flex gap-2">
                <flux:button href="{{ route('productos.edit', $producto) }}" variant="primary">Editar</flux:button>
                <flux:button href="{{ route('productos.index') }}">Volver</flux:button>
            </div>
        </div>

        <div class="flex flex-col gap-4">
            @if ($producto->imagen)
                <img src="{{ asset('storage/' . $producto->imagen) }}" alt="imagen" class="w-32 h-32 object-cover rounded">
            @endif

            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500">Local</p>
                    <p class="font-medium">{{ $producto->local->nombre }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Precio</p>
                    <p class="font-medium">${{ number_format($producto->precio, 2) }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Estatus</p>
                    @if ($producto->estatus)
                        <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">Activo</span>
                    @else
                        <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded-full">Inactivo</span>
                    @endif
                </div>
                <div class="col-span-2">
                    <p class="text-gray-500">Descripción</p>
                    <p class="font-medium">{{ $producto->descripcion ?? 'Sin descripción' }}</p>
                </div>
            </div>

            <div>
                <p class="text-gray-500 text-sm mb-2">Categorías</p>
                <div class="flex flex-wrap gap-2">
                    @forelse ($producto->categorias as $categoria)
                        <span class="px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded-full">{{ $categoria->nombre }}</span>
                    @empty
                        <span class="text-gray-400 text-sm">Sin categorías asignadas</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
