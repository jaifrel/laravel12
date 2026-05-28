<x-layouts::app :title="__('Ver Cliente')">
    <div class="max-w-2xl">
        <div class="flex justify-between items-center mb-6">
            <flux:heading size="xl">{{ $cliente->nombre }}</flux:heading>
            <div class="flex gap-2">
                <flux:button href="{{ route('clientes.edit', $cliente) }}" variant="primary">Editar</flux:button>
                <flux:button href="{{ route('clientes.index') }}">Volver</flux:button>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4 text-sm mb-6">
            <div>
                <p class="text-gray-500">Correo</p>
                <p class="font-medium">{{ $cliente->correo }}</p>
            </div>
            <div>
                <p class="text-gray-500">Teléfono</p>
                <p class="font-medium">{{ $cliente->telefono }}</p>
            </div>
            <div class="col-span-2">
                <p class="text-gray-500">Observaciones</p>
                <p class="font-medium">{{ $cliente->observaciones ?? 'Sin observaciones' }}</p>
            </div>
        </div>

        <div>
            <p class="text-gray-500 text-sm mb-2">Direcciones</p>
            <div class="flex flex-col gap-2">
                @forelse ($cliente->direcciones as $direccion)
                    <div class="px-4 py-2 bg-gray-50 border border-gray-200 rounded-lg text-sm">
                        {{ $direccion->direccion }}
                    </div>
                @empty
                    <p class="text-gray-400 text-sm">Sin direcciones registradas</p>
                @endforelse
            </div>
        </div>
    </div>
</x-layouts::app>
