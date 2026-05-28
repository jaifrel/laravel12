<x-layouts::app :title="__('Ver Local')">
    <div class="max-w-2xl">
        <div class="flex justify-between items-center mb-6">
            <flux:heading size="xl">{{ $local->nombre }}</flux:heading>
            <div class="flex gap-2">
                <flux:button href="{{ route('locales.edit', $local) }}" variant="primary">Editar</flux:button>
                <flux:button href="{{ route('locales.index') }}">Volver</flux:button>
            </div>
        </div>

        <div class="flex flex-col gap-4">
            @if ($local->logo)
                <img src="{{ asset('storage/' . $local->logo) }}" alt="logo" class="w-24 h-24 object-cover rounded-full">
            @endif

            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500">Tipo de Local</p>
                    <p class="font-medium">{{ $local->tipoLocal->nombre }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Estatus</p>
                    @if ($local->estatus)
                        <span class="px-2 py-1 text-xs bg-green-100 text-green-700 rounded-full">Activo</span>
                    @else
                        <span class="px-2 py-1 text-xs bg-red-100 text-red-700 rounded-full">Inactivo</span>
                    @endif
                </div>
                <div>
                    <p class="text-gray-500">Dirección</p>
                    <p class="font-medium">{{ $local->direccion }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Teléfono</p>
                    <p class="font-medium">{{ $local->telefono }}</p>
                </div>
                <div>
                    <p class="text-gray-500">RUC</p>
                    <p class="font-medium">{{ $local->ruc }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Banco</p>
                    <p class="font-medium">{{ $local->banco }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Cuenta Bancaria</p>
                    <p class="font-medium">{{ $local->cuenta_bancaria }}</p>
                </div>
                <div>
                    <p class="text-gray-500">Tipo de Cuenta</p>
                    <p class="font-medium">{{ ucfirst($local->tipo_cuenta) }}</p>
                </div>
            </div>

            <div>
                <p class="text-gray-500 text-sm mb-2">Categorías</p>
                <div class="flex flex-wrap gap-2">
                    @forelse ($local->categorias as $categoria)
                        <span class="px-2 py-1 text-xs bg-blue-100 text-blue-700 rounded-full">{{ $categoria->nombre }}</span>
                    @empty
                        <span class="text-gray-400 text-sm">Sin categorías asignadas</span>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</x-layouts::app>
