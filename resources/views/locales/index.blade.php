<x-layouts::app :title="__('Locales')">
    <div class="flex justify-between items-center mb-6">
        <flux:heading size="xl">Locales</flux:heading>
        <flux:button href="{{ route('locales.create') }}" variant="primary">
            Agregar Local
        </flux:button>
    </div>

    <table class="w-full text-sm text-left border border-gray-200 rounded-lg overflow-hidden">
        <thead class="bg-gray-100 text-gray-700">
            <tr>
                <th class="px-4 py-3">Logo</th>
                <th class="px-4 py-3">Nombre</th>
                <th class="px-4 py-3">Tipo</th>
                <th class="px-4 py-3">Teléfono</th>
                <th class="px-4 py-3">Estatus</th>
                <th class="px-4 py-3">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($locales as $local)
                <tr class="border-t border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3">
                        @if ($local->logo)
                            <img src="{{ asset('storage/' . $local->logo) }}" alt="logo" class="w-10 h-10 object-cover rounded-full">
                        @else
                            <span class="text-gray-400">Sin logo</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">{{ $local->nombre }}</td>
                    <td class="px-4 py-3">{{ $local->tipoLocal->nombre }}</td>
                    <td class="px-4 py-3">{{ $local->telefono }}</td>
                    <td class="px-4 py-3">
                        @if ($local->estatus)
                            <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">Activo</span>
                        @else
                            <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded-full">Inactivo</span>
                        @endif
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <flux:button href="{{ route('locales.show', $local) }}" size="sm">
                                Ver
                            </flux:button>
                            <flux:button href="{{ route('locales.edit', $local) }}" size="sm" variant="primary">
                                Editar
                            </flux:button>
                            <form action="{{ route('locales.destroy', $local) }}" method="POST">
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
