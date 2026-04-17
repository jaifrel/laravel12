<x-layouts::app :title="__('Dashboard')">
    <h1>View User</h1>
    <p>Nombre: {{ $user->name }}</p>
    <p>Email: {{ $user->email }}</p>
</x-layouts::app>
