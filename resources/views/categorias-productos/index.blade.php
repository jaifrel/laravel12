<x-layouts::app :title="__('Categorías de Productos')">
    <div class="flex justify-between items-center mb-6">
        <flux:heading size="xl">Categorías de Productos</flux:heading>
        <flux:button href="{{ route('categorias-productos.create') }}" variant="primary">
            Agregar Categoría
        </flux:button>
    </div>

    <table class="w-full text-sm text-left border border-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-gray-100 text-gray-700">
            <tr>
                <th class="px-4 py-3">#</th>
                <th class="px-4 py-3">Nombre</th>
                <th class="px-4 py-3">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categorias as $categoria)
                <tr class="border-t border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $categoria->id }}</td>
                    <td class="px-4 py-3">{{ $categoria->nombre }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <flux:button href="{{ route('categorias-productos.edit', $categoria) }}" size="sm" variant="primary">
                                Editar
                            </flux:button>
                            <form action="{{ route('categorias-productos.destroy', $categoria) }}" method="POST">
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
