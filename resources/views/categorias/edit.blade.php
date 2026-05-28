<x-layouts::app :title="__('Editar Categoría')">
    <div class="max-w-lg">
        <flux:heading size="xl" class="mb-6">Editar Categoría</flux:heading>

        <form action="{{ route('categorias.update', $categoria) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="flex flex-col gap-4">
                <flux:input
                    label="Nombre"
                    name="nombre"
                    value="{{ old('nombre', $categoria->nombre) }}"
                    required
                />

                @if ($categoria->icono)
                    <div>
                        <p class="text-sm text-gray-500 mb-1">Icono actual:</p>
                        <img src="{{ asset('storage/' . $categoria->icono) }}" alt="icono" class="w-16 h-16 object-cover rounded">
                    </div>
                @endif

                <flux:input
                    label="Nuevo Icono"
                    name="icono"
                    type="file"
                    accept="image/*"
                />

                <div class="flex gap-2">
                    <flux:button type="submit" variant="primary">Actualizar</flux:button>
                    <flux:button href="{{ route('categorias.index') }}">Cancelar</flux:button>
                </div>
            </div>
        </form>
    </div>
</x-layouts::app>
