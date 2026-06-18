<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSitioRequest;
use App\Http\Requests\UpdateSitioRequest;
use App\Models\Sitio;
use Illuminate\Http\Request;

class SitioController extends Controller
{
    public function index(Request $request)
    {
        $query = auth()->user()->sitios()->latest();

        if ($request->filled('buscar')) {
            $query->where('titulo', 'ILIKE', '%' . $request->buscar . '%');
        }

        if ($request->filled('categoria')) {
            $query->where('categoria', $request->categoria);
        }

        $sitios = $query->paginate(8)->withQueryString();

        return view('sitios.index', [
            'sitios' => $sitios,
            'categorias' => Sitio::CATEGORIAS,
            'buscar' => $request->buscar,
            'categoriaSeleccionada' => $request->categoria,
        ]);
    }

    public function create()
    {
        return view('sitios.create', [
            'categorias' => Sitio::CATEGORIAS,
        ]);
    }

    public function store(StoreSitioRequest $request)
    {
        $datos = $request->validated();
        $datos['destacado'] = $request->boolean('destacado');

        auth()->user()->sitios()->create($datos);

        return redirect()
            ->route('sitios.index')
            ->with('success', 'Sitio favorito creado correctamente.');
    }

    public function show(Sitio $sitio)
    {
        abort(404);
    }

    public function edit(Sitio $sitio)
    {
        $this->autorizarSitio($sitio);

        return view('sitios.edit', [
            'sitio' => $sitio,
            'categorias' => Sitio::CATEGORIAS,
        ]);
    }

    public function update(UpdateSitioRequest $request, Sitio $sitio)
    {
        $this->autorizarSitio($sitio);

        $datos = $request->validated();
        $datos['destacado'] = $request->boolean('destacado');

        $sitio->update($datos);

        return redirect()
            ->route('sitios.index')
            ->with('success', 'Sitio favorito actualizado correctamente.');
    }

    public function destroy(Sitio $sitio)
    {
        $this->autorizarSitio($sitio);

        $sitio->delete();

        return redirect()
            ->route('sitios.index')
            ->with('success', 'Sitio favorito eliminado correctamente.');
    }

    private function autorizarSitio(Sitio $sitio): void
    {
        if ($sitio->user_id !== auth()->id()) {
            abort(403, 'No tienes permiso para acceder a este sitio.');
        }
    }
}