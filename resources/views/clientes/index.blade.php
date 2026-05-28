<x-layouts::app :title="__('Clientes')">
    <div class="flex justify-between items-center mb-6">
        <flux:heading size="xl">Clientes</flux:heading>
        <flux:button href="{{ route('clientes.create') }}" variant="primary">
            Agregar Cliente
        </flux:button>
    </div>

    <table class="w-full text-sm text-left border border-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-gray-100 text-gray-700">
            <tr>
                <th class="px-4 py-3">#</th>
                <th class="px-4 py-3">Nombre</th>
                <th class="px-4 py-3">Correo</th>
                <th class="px-4 py-3">Teléfono</th>
                <th class="px-4 py-3">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($clientes as $cliente)
                <tr class="border-t border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $cliente->id }}</td>
                    <td class="px-4 py-3">{{ $cliente->nombre }}</td>
                    <td class="px-4 py-3">{{ $cliente->correo }}</td>
                    <td class="px-4 py-3">{{ $cliente->telefono }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <flux:button href="{{ route('clientes.show', $cliente) }}" size="sm">
                                Ver
                            </flux:button>
                            <flux:button href="{{ route('clientes.edit', $cliente) }}" size="sm" variant="primary">
                                Editar
                            </flux:button>
                            <form action="{{ route('clientes.destroy', $cliente) }}" method="POST">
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
