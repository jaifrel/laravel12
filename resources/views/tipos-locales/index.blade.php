<x-layouts::app :title="__('Tipos de Local')">
    <div class="flex justify-between items-center mb-6">
        <flux:heading size="xl">Tipos de Local</flux:heading>
        <flux:button href="{{ route('tipos-locales.create') }}" variant="primary">
            Agregar Tipo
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
            @foreach ($tiposLocales as $tipoLocal)
                <tr class="border-t border-gray-200 hover:bg-gray-50">
                    <td class="px-4 py-3">{{ $tipoLocal->id }}</td>
                    <td class="px-4 py-3">{{ $tipoLocal->nombre }}</td>
                    <td class="px-4 py-3">
                        <div class="flex gap-2">
                            <flux:button href="{{ route('tipos-locales.edit', $tipoLocal) }}" size="sm" variant="primary">
                                Editar
                            </flux:button>
                            <form action="{{ route('tipos-locales.destroy', $tipoLocal) }}" method="POST">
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
