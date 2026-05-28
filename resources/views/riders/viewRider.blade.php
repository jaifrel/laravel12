<x-layouts::app :title="__('Dashboard')">
    <form action="{{ route('categorias.update', $categoria->id) }}" method="POST">
        @csrf
        <div class="flex gap-4 my-4">
            <flux:input type="text" name="name" placeholder="Nombre de Categoría" />
            <flux:button type="submit">Actualizar</flux:button>
        </div>
    </form>
    <h1>View Categoría</h1>
    <p>Id: {{ $categoria->id }}</p>
    <p>Nombre: {{ $categoria->name }}</p>
</x-layouts::app>
