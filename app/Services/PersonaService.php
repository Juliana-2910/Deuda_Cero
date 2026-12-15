<?php

namespace App\Services;

use App\Models\Persona;
use App\Repositories\PersonaRepository;
use Illuminate\Database\Eloquent\Collection;

class PersonaService
{
    protected PersonaRepository $personaRepository;

    public function __construct(PersonaRepository $personaRepository)
    {
        $this->personaRepository = $personaRepository;
    }

    // Listar personas
    public function obtenerTodas(): Collection
    {
        return $this->personaRepository->obtenerTodas();
    }

    // Buscar persona
    public function buscarPorId(int $id): ?Persona
    {
        return $this->personaRepository->buscarPorId($id);
    }

    // Registrar persona
    public function crear(array $datos): Persona
    {
        return $this->personaRepository->crear($datos);
    }

    // Actualizar persona
    public function actualizar(int $id, array $datos): bool
    {
        $persona = $this->personaRepository->buscarPorId($id);

        if (!$persona) {
            throw new \InvalidArgumentException('La persona que intenta actualizar no existe.');
        }

        return $this->personaRepository->actualizar($persona, $datos);
    }

    // Eliminar persona
    public function eliminar(int $id): bool
    {
        $persona = $this->personaRepository->buscarPorId($id);

        if (!$persona) {
            throw new \InvalidArgumentException('La persona que intenta eliminar no existe.');
        }

        return $this->personaRepository->eliminar($persona);
    }
}
