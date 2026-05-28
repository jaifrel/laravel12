<x-layouts::app :title="__('Crear Categoría de Producto')">
    <div class="max-w-lg">
        <flux:heading size="xl" class="mb-6">Crear Categoría de Producto</flux:heading>

        <form action="{{ route('categorias-productos.store') }}" method="POST">
            @csrf
            <div class="flex flex-col gap-4">
                <flux:input
                    label="Nombre"
                    name="nombre"
                    value="{{ old('nombre') }}"
                    required
                />

                <div class="flex gap-2">
                    <flux:button type="submit" variant="primary">Guardar</flux:button>
                    <flux:button href="{{ route('categorias-productos.index') }}">Cancelar</flux:button>
                </div>
            </div>
        </form>
    </div>
</x-layouts::app>
