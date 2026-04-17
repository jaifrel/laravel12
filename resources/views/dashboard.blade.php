<x-layouts::app :title="__('Dashboard')">
    <h1>Dashboard</h1>
    <p>Count users: {{ $count_users }}</p>
    <form action="{{ route('dashboard.store') }}" method="POST">
        @csrf
        <div class="flex gap-4 my-4">
            <flux:input type="text" name="name" placeholder="Nombre"/>
            <flux:input type="email" name="email" placeholder="Email"/>
            <flux:input type="password" name="password" placeholder="Password"/>
            <flux:button type="submit">Crear</flux:button>
        </div>
    </form>
    <ul>
        @foreach ($users as $user )
            <flux:callout icon="user" class="m-4">
                <flux:callout.heading>{{  $user->name  }}</flux:callout.heading>

                <flux:callout.text>
                    {{  $user->email  }}
                    <flux:callout.link href="{{ route('dashboard.delete', $user->id) }}">Eliminar</flux:callout.link>
                    <flux:callout.link href="{{ route('dashboard.update', $user->id) }}">Actualizar</flux:callout.link>
                    <flux:callout.link href="{{ route('dashboard.show', $user->id) }}">Ver</flux:callout.link>
                </flux:callout.text>
            </flux:callout>
        @endforeach
    </ul>
</x-layouts::app>
