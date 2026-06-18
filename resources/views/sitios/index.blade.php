<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                Mis sitios favoritos
            </h2>

            <a
                href="{{ route('sitios.create') }}"
                class="rounded-md bg-indigo-600 px-4 py-2 text-sm text-white hover:bg-indigo-700"
            >
                Nuevo sitio
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="mb-4 rounded-md bg-green-100 p-4 text-green-800">
                    {{ session('success') }}
                </div>
            @endif

            <div class="mb-6 rounded-lg bg-white p-6 shadow-sm">
                <form method="GET" action="{{ route('sitios.index') }}" class="grid gap-4 md:grid-cols-3">
                    <div>
                        <label for="buscar" class="block text-sm font-medium text-gray-700">
                            Buscar por título
                        </label>

                        <input
                            type="text"
                            name="buscar"
                            id="buscar"
                            value="{{ $buscar }}"
                            placeholder="Ejemplo: Laravel"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                    </div>

                    <div>
                        <label for="categoria" class="block text-sm font-medium text-gray-700">
                            Filtrar por categoría
                        </label>

                        <select
                            name="categoria"
                            id="categoria"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                        >
                            <option value="">Todas</option>

                            @foreach ($categorias as $categoria)
                                <option value="{{ $categoria }}" @selected($categoriaSeleccionada === $categoria)>
                                    {{ $categoria }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-end gap-2">
                        <button
                            type="submit"
                            class="rounded-md bg-gray-800 px-4 py-2 text-white hover:bg-gray-900"
                        >
                            Aplicar
                        </button>

                        <a
                            href="{{ route('sitios.index') }}"
                            class="rounded-md bg-gray-200 px-4 py-2 text-gray-700 hover:bg-gray-300"
                        >
                            Limpiar
                        </a>
                    </div>
                </form>
            </div>

            <div class="overflow-hidden rounded-lg bg-white shadow-sm">
                @forelse ($sitios as $sitio)
                    <div class="border-b p-6 last:border-b-0">
                        <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="text-lg font-bold text-gray-900">
                                        {{ $sitio->titulo }}
                                    </h3>

                                    @if ($sitio->destacado)
                                        <span class="rounded-full bg-yellow-100 px-2 py-1 text-xs font-semibold text-yellow-800">
                                            Destacado
                                        </span>
                                    @endif
                                </div>

                                <a
                                    href="{{ $sitio->url }}"
                                    target="_blank"
                                    rel="noopener noreferrer"
                                    class="text-sm text-indigo-600 hover:underline"
                                >
                                    {{ $sitio->url }}
                                </a>

                                <p class="mt-2 text-sm text-gray-600">
                                    Categoría: {{ $sitio->categoria }}
                                </p>

                                @if ($sitio->descripcion)
                                    <p class="mt-2 text-gray-700">
                                        {{ $sitio->descripcion }}
                                    </p>
                                @endif
                            </div>

                            <div class="flex gap-2">
                                <a
                                    href="{{ route('sitios.edit', $sitio) }}"
                                    class="rounded-md bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700"
                                >
                                    Editar
                                </a>

                                <form
                                    action="{{ route('sitios.destroy', $sitio) }}"
                                    method="POST"
                                    onsubmit="return confirm('¿Seguro que deseas eliminar este sitio favorito?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="rounded-md bg-red-600 px-3 py-2 text-sm text-white hover:bg-red-700"
                                    >
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-6 text-center text-gray-600">
                        No tienes sitios favoritos registrados.
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $sitios->links() }}
            </div>
        </div>
    </div>
</x-app-layout>