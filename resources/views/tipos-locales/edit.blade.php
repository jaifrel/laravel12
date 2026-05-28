<x-layouts::app :title="__('Editar Tipo de Local')">
    <div class="max-w-lg">
        <flux:heading size="xl" class="mb-6">Editar Tipo de Local</flux:heading>

        <form action="{{ route('tipos-locales.update', $tipoLocal) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="flex flex-col gap-4">
                <flux:input
                    label="Nombre"
                    name="nombre"
                    value="{{ old('nombre', $tipoLocal->nombre) }}"
                    required
                />

                <div class="flex gap-2">
                    <flux:button type="submit" variant="primary">Actualizar</flux:button>
                    <flux:button href="{{ route('tipos-locales.index') }}">Cancelar</flux:button>
                </div>
            </div>
        </form>
    </div>
</x-layouts::app>
