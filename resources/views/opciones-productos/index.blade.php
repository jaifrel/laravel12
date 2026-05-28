<x-layouts::app :title="__('Opciones de Productos')">
    <div class="flex justify-between items-center mb-6">
        <flux:heading size="xl">Opciones de Productos</flux:heading>
        <flux:button href="{{ route('opciones-productos.create') }}" variant="primary">
            Agregar Opción
        </flux:button>
    </div>

    <table class="w-full text-sm text-left border border-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-gray-100 text-gray-700">
            <tr>
                <th class="px-4 py-3">Nombre</th>
                <th class="px-4 py-3">Obligatorio</th>
                <th class="px-4 py-3">Múltiple</th>
                <th class="px-4 py-3">Variantes</th>
                <th class="px-4 py-3">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($opciones as $opcion)
                <tr class="border-t border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $opcion->nombre }}</td>
                    <td class="px-4 py-3">
                        @if ($opcion->obligatorio)
                            <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded-full">Sí</span>
                        @else
                            <span class="px-2 py-1 text-xs bg-gray-100 text-gray-600 rounded-full">No</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        @if ($opcion->multiple)
                            <span class="px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded-full">Sí</span>
                        @else
                            <span class="px-2 py-1 text-xs bg-gray-100 text-gray-600 rounded-full">No</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap gap-1">
                            @foreach ($opcion->variantes as $variante)
                                <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">
                                    {{ $variante->nombre }} (+${{ number_format($variante->precio_adicional, 2) }})
                                </span>
                            @endforeach
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <flux:button href="{{ route('opciones-productos.edit', $opcion) }}" size="sm" variant="primary">
                                Editar
                            </flux:button>
                            <form action="{{ route('opciones-productos.destroy', $opcion) }}" method="POST">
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
