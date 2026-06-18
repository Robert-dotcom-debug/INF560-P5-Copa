@csrf

<div>
    <label for="titulo" class="block text-sm font-medium text-gray-700">
        Título
    </label>

    <input
        type="text"
        name="titulo"
        id="titulo"
        value="{{ old('titulo', $sitio->titulo ?? '') }}"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        required
    >

    @error('titulo')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mt-4">
    <label for="url" class="block text-sm font-medium text-gray-700">
        URL
    </label>

    <input
        type="url"
        name="url"
        id="url"
        value="{{ old('url', $sitio->url ?? '') }}"
        placeholder="https://ejemplo.com"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        required
    >

    @error('url')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mt-4">
    <label for="categoria" class="block text-sm font-medium text-gray-700">
        Categoría
    </label>

    <select
        name="categoria"
        id="categoria"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        required
    >
        <option value="">Seleccione una categoría</option>

        @foreach ($categorias as $categoria)
            <option
                value="{{ $categoria }}"
                @selected(old('categoria', $sitio->categoria ?? '') === $categoria)
            >
                {{ $categoria }}
            </option>
        @endforeach
    </select>

    @error('categoria')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mt-4">
    <label for="descripcion" class="block text-sm font-medium text-gray-700">
        Descripción
    </label>

    <textarea
        name="descripcion"
        id="descripcion"
        rows="4"
        maxlength="500"
        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
    >{{ old('descripcion', $sitio->descripcion ?? '') }}</textarea>

    @error('descripcion')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mt-4 flex items-center">
    <input
        type="checkbox"
        name="destacado"
        id="destacado"
        value="1"
        @checked(old('destacado', $sitio->destacado ?? false))
        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
    >

    <label for="destacado" class="ml-2 text-sm text-gray-700">
        Marcar como destacado
    </label>

    @error('destacado')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mt-6 flex items-center gap-3">
    <button
        type="submit"
        class="rounded-md bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700"
    >
        Guardar
    </button>

    <a
        href="{{ route('sitios.index') }}"
        class="rounded-md bg-gray-200 px-4 py-2 text-gray-700 hover:bg-gray-300"
    >
        Cancelar
    </a>
</div>