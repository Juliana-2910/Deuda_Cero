<?php

namespace App\Repositories;
use App\Models\Persona;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;


class PersonaRepository
{
    // Listar todas las personas
    public function obtenerTodas(): LengthAwarePaginator
    {
        return Persona::orderBy('id','asc')->paginate(8);
    }

    // Buscar una persona por su ID
    public function buscarPorId(int $id): ?Persona
    {
        return Persona::find($id);
    }

    // Registrar una persona
    public function crear(array $datos): Persona
    {
        return Persona::create($datos);
    }

    // Actualizar una persona
    public function actualizar(Persona $persona, array $datos): bool
    {
        return $persona->update($datos);
    }

    // Eliminar una persona
    public function eliminar(Persona $persona): bool
    {
        return $persona->delete();
    }
}
