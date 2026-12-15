<?php

namespace App\Http\Controllers;

use App\Services\PersonaService;
use App\Http\Requests\PersonaStoreRequest;
use App\Http\Requests\PersonaUpdateRequest;
use Exception;
use Illuminate\Database\QueryException;

class PersonaController extends Controller
{
    private PersonaService $personaService;

    public function __construct(PersonaService $personaService)
    {
        $this->personaService = $personaService;
    }

    // Listar personas
    public function index()
    {
        $personas = $this->personaService->obtenerTodas();

        return view('personas.index', compact('personas'));
    }

    // Mostrar formulario de registro
    public function create()
    {
        return view('personas.create');
    }

    // Registrar persona
    public function store(PersonaStoreRequest $request)
    {
        $this->personaService->crear($request->validated());

        return redirect()->route('personas.index')->with('registrar', 'Persona registrada correctamente.');
    }

    public function show(int $id)
    {
        //
    }

    // Mostrar formulario de edición
    public function edit(int $id)
    {
        $persona = $this->personaService->buscarPorId($id);

        return view('personas.edit', compact('persona'));
    }

    // Actualizar persona
    public function update(PersonaUpdateRequest $request, int $id)
    {
        $this->personaService->actualizar($id, $request->validated());

        return redirect()->route('personas.index')->with('actualizar', 'Persona actualizada correctamente.');
    }

    // Eliminar persona
    public function destroy(int $id)
    {
        try {
            $this->personaService->eliminar($id);
        } catch (QueryException $e) {
            return back()->with('alertar', 'No se puede eliminar la persona porque tiene información relacionada.');
        } catch (Exception $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()->route('personas.index')->with('eliminar', 'Persona eliminada correctamente.');
    }
}
