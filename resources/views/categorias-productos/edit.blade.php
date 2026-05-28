<x-layouts::app :title="__('Editar Categoría de Producto')">
    <div class="max-w-lg">
        <flux:heading size="xl" class="mb-6">Editar Categoría de Producto</flux:heading>

        <form action="{{ route('categorias-productos.update', $categoriaProducto) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="flex flex-col gap-4">
                <flux:input
                    label="Nombre"
                    name="nombre"
                    value="{{ old('nombre', $categoriaProducto->nombre) }}"
                    required
                />

                <div class="flex gap-2">
                    <flux:button type="submit" variant="primary">Actualizar</flux:button>
                    <flux:button href="{{ route('categorias-productos.index') }}">Cancelar</flux:button>
                </div>
            </div>
        </form>
    </div>
</x-layouts::app>
