<x-layouts::app :title="__('Crear Categoría')">
    <div class="max-w-lg">
        <flux:heading size="xl" class="mb-6">Crear Categoría</flux:heading>

        <form action="{{ route('categorias.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="flex flex-col gap-4">
                <flux:input
                    label="Nombre"
                    name="nombre"
                    value="{{ old('nombre') }}"
                    required
                />

                <flux:input
                    label="Icono"
                    name="icono"
                    type="file"
                    accept="image/*"
                />

                <div class="flex gap-2">
                    <flux:button type="submit" variant="primary">Guardar</flux:button>
                    <flux:button href="{{ route('categorias.index') }}">Cancelar</flux:button>
                </div>
            </div>
        </form>
    </div>
</x-layouts::app>
