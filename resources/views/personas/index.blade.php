@extends('layouts.app')

@section('title', 'Personas · Deuda Cero')

@section('content')

<div class="mx-auto max-w-[1200px] px-4 py-8 sm:px-6 lg:px-8">

    {{-- Encabezado --}}
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <p class="mb-1 text-sm font-semibold text-[#12A594]">Administración</p>
            <h1 class="text-2xl font-extrabold text-[#0B3A4A] sm:text-3xl">Personas</h1>
            <p class="mt-2 text-sm text-[#4A636C]">Administra las personas relacionadas con tus obligaciones financieras.</p>
        </div>

        <a href="{{ route('personas.create') }}"
            class="mt-2 inline-flex items-center justify-center gap-2 rounded-xl bg-[#0B3A4A] px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#0E8F81] sm:mt-13">
            <i data-lucide="user-plus" class="h-5 w-5"></i>
            Nueva persona
        </a>
    </div>

    {{-- Listado --}}
    <div class="overflow-hidden rounded-2xl border border-[#DDEBE7] bg-white shadow-sm">

        <div class="flex flex-col gap-4 border-b border-[#E8EFED] p-5 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-lg font-bold text-[#0B3A4A]">Listado de personas</h2>
                <p class="mt-1 text-sm text-[#4A636C]">Consulta y administra tus contactos.</p>
            </div>

            <div class="relative w-full sm:max-w-xs">
                <i data-lucide="search" class="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-[#8BA19B]"></i>
                    <input
                        type="text"
                        id="buscarPersona"
                        placeholder="Buscar persona..."
                        class="w-full rounded-xl border border-[#DDEBE7] py-3 pl-10 pr-10 text-sm text-[#0B3A4A] outline-none transition placeholder:text-[#9AADA7] focus:border-[#12A594] focus:ring-2 focus:ring-[#DDF3EE]"
                    >
                <button
                    type="button"
                    id="limpiarBusqueda"
                    class="absolute right-3 top-1/2 -translate-y-1/2 text-[#8BA19B] transition hover:text-[#D9655B]"
                    title="Limpiar búsqueda">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>
        </div>

        @if($personas->isNotEmpty())

            {{-- Tabla para escritorio --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="w-full text-left">
                    <thead class="bg-[#F5F7F6]">
                        <tr class="text-xs font-bold uppercase tracking-wide text-[#4A636C]">
                            <th class="px-6 py-4">ID</th>
                            <th class="px-6 py-4">Persona</th>
                            <th class="px-6 py-4">Teléfono</th>
                            <th class="px-6 py-4">Correo electrónico</th>
                            <th class="px-6 py-4 text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#E8EFED]">
                        @foreach($personas as $persona)
                            <tr class="fila-persona transition hover:bg-[#F8FBFA]">
                                <td class="px-6 py-4 text-sm font-medium text-[#8BA19B]">#{{ str_pad($persona->id, 3, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-[#DDF3EE] font-bold text-[#0B3A4A]">
                                            {{ strtoupper(substr($persona->nombre, 0, 1)) }}
                                        </div>
                                        <span class="font-semibold text-[#0B3A4A]">{{ $persona->nombre }}</span>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-sm text-[#4A636C]">
                                    {{ $persona->telefono ?: 'No registrado' }}
                                </td>

                                <td class="px-6 py-4 text-sm text-[#4A636C]">
                                    {{ $persona->correo ?: 'No registrado' }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-center gap-2">

                                        {{-- Ver --}}
                                        <button
                                            type="button"
                                            class="btn-ver rounded-lg bg-[#F0F7F4] p-2 text-[#4A8F7F] transition hover:bg-[#DDF3EE]"
                                            title="Ver persona"
                                            data-id="{{ $persona->id }}"
                                            data-nombre="{{ $persona->nombre }}"
                                            data-telefono="{{ $persona->telefono }}"
                                            data-correo="{{ $persona->correo }}"
                                            data-observaciones="{{ $persona->observaciones }}"
                                        >
                                            <i data-lucide="eye" class="h-4 w-4"></i>
                                        </button>

                                        {{-- Editar --}}
                                        <a href="{{ route('personas.edit', $persona->id) }}"
                                            title="Editar persona"
                                            class="rounded-lg bg-[#DDF3EE] p-2 text-[#0B3A4A] transition hover:bg-[#C6EAE1]">
                                            <i data-lucide="pencil" class="h-4 w-4"></i>
                                        </a>

                                        {{-- Eliminar --}}
                                        <form action="{{ route('personas.destroy', $persona->id) }}" method="POST"
                                            class="form-eliminar" data-nombre="{{ $persona->nombre }}">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="Eliminar persona"
                                                class="rounded-lg bg-[#FBECEA] p-2 text-[#D9655B] transition hover:bg-[#F7DAD6]">
                                                <i data-lucide="trash-2" class="h-4 w-4"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>


            {{-- Tarjetas para móviles --}}
            <div class="divide-y divide-[#E8EFED] md:hidden">
                @foreach($personas as $persona)
                    <div class="tarjeta-persona p-5">

                        {{-- Encabezado de la tarjeta --}}
                        <div class="mb-4 flex items-center gap-3">
                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#DDF3EE] font-bold text-[#0B3A4A]">
                                {{ strtoupper(substr($persona->nombre, 0, 1)) }}
                            </div>

                            <div class="min-w-0 flex-1">
                                <h3 class="truncate font-bold text-[#0B3A4A]">{{ $persona->nombre }}</h3>
                            </div>

                            <span class="shrink-0 rounded-lg bg-[#F5F7F6] px-2.5 py-1.5 text-xs font-semibold text-[#8BA19B]">
                                #{{ str_pad($persona->id, 3, '0', STR_PAD_LEFT) }}
                            </span>
                        </div>

                        {{-- Información de contacto --}}
                        <div class="space-y-3 text-sm text-[#4A636C]">
                            <p class="flex items-center gap-2">
                                <i data-lucide="phone" class="h-4 w-4 shrink-0 text-[#12A594]"></i>
                                {{ $persona->telefono ?: 'No registrado' }}
                            </p>

                            <p class="flex items-center gap-2 break-all">
                                <i data-lucide="mail" class="h-4 w-4 shrink-0 text-[#12A594]"></i>
                                {{ $persona->correo ?: 'No registrado' }}
                            </p>
                        </div>

                        {{-- Acciones --}}
                        <div class="mt-4 flex gap-2">

                            {{-- Ver --}}
                            <button
                                type="button"
                                class="btn-ver flex flex-1 items-center justify-center gap-2 rounded-lg bg-[#F0F7F4] px-3 py-2.5 text-sm font-semibold text-[#4A8F7F] transition hover:bg-[#DDF3EE]"
                                data-id="{{ $persona->id }}"
                                data-nombre="{{ $persona->nombre }}"
                                data-telefono="{{ $persona->telefono }}"
                                data-correo="{{ $persona->correo }}"
                                data-observaciones="{{ $persona->observaciones }}"
                            >
                                <i data-lucide="eye" class="h-4 w-4"></i>
                                Ver
                            </button>

                            {{-- Editar --}}
                            <a href="{{ route('personas.edit', $persona->id) }}"
                                class="flex flex-1 items-center justify-center gap-2 rounded-lg bg-[#DDF3EE] px-3 py-2.5 text-sm font-semibold text-[#0B3A4A] transition hover:bg-[#C6EAE1]">
                                <i data-lucide="pencil" class="h-4 w-4"></i>
                                Editar
                            </a>

                            {{-- Eliminar --}}
                            <form action="{{ route('personas.destroy', $persona->id) }}" method="POST"
                                class="form-eliminar flex-1" data-nombre="{{ $persona->nombre }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="flex w-full items-center justify-center gap-2 rounded-lg bg-[#FBECEA] px-3 py-2.5 text-sm font-semibold text-[#D9655B] transition hover:bg-[#F7DAD6]">
                                    <i data-lucide="trash-2" class="h-4 w-4"></i>
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Sin resultados de búsqueda --}}
            <div id="sinResultados" class="hidden px-6 py-10 text-center">
                <i data-lucide="search-x" class="mx-auto mb-3 h-9 w-9 text-[#8BA19B]"></i>
                <p class="font-semibold text-[#0B3A4A]">No se encontraron personas.</p>
                <p class="mt-1 text-sm text-[#4A636C]">Intenta con otro nombre, teléfono o correo.</p>
            </div>

            {{-- Paginación --}}
            @if($personas->hasPages())
                <div class="flex flex-col gap-4 border-t border-[#E8EFED] bg-[#FAFCFB] px-5 py-5 sm:flex-row sm:items-center sm:justify-between">

                    <p class="text-center text-sm text-[#4A636C] sm:text-left">
                        Mostrando
                        <span class="font-semibold text-[#0B3A4A]">{{ $personas->firstItem() }}</span>
                        a
                        <span class="font-semibold text-[#0B3A4A]">{{ $personas->lastItem() }}</span>
                        de
                        <span class="font-semibold text-[#0B3A4A]">{{ $personas->total() }}</span>
                        personas
                    </p>

                    <div class="flex flex-wrap items-center justify-center gap-1.5">

                        {{-- Anterior --}}
                        @if($personas->onFirstPage())
                            <span class="flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg border border-[#E8EFED] text-[#B8C8C3]">
                                <i data-lucide="chevron-left" class="h-4 w-4"></i>
                            </span>
                        @else
                            <a href="{{ $personas->previousPageUrl() }}"
                                class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#DDEBE7] bg-white text-[#0B3A4A] transition hover:border-[#12A594] hover:bg-[#DDF3EE]">
                                <i data-lucide="chevron-left" class="h-4 w-4"></i>
                            </a>
                        @endif

                        {{-- Números --}}
                        @foreach($personas->getUrlRange(max(1, $personas->currentPage() - 1), min($personas->lastPage(), $personas->currentPage() + 1)) as $pagina => $url)
                            @if($pagina == $personas->currentPage())
                                <span class="flex h-9 min-w-9 items-center justify-center rounded-lg bg-[#0B3A4A] px-3 text-sm font-bold text-white shadow-sm">
                                    {{ $pagina }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                    class="flex h-9 min-w-9 items-center justify-center rounded-lg border border-[#DDEBE7] bg-white px-3 text-sm font-semibold text-[#4A636C] transition hover:border-[#12A594] hover:bg-[#DDF3EE] hover:text-[#0B3A4A]">
                                    {{ $pagina }}
                                </a>
                            @endif
                        @endforeach

                        {{-- Siguiente --}}
                        @if($personas->hasMorePages())
                            <a href="{{ $personas->nextPageUrl() }}"
                                class="flex h-9 w-9 items-center justify-center rounded-lg border border-[#DDEBE7] bg-white text-[#0B3A4A] transition hover:border-[#12A594] hover:bg-[#DDF3EE]">
                                <i data-lucide="chevron-right" class="h-4 w-4"></i>
                            </a>
                        @else
                            <span class="flex h-9 w-9 cursor-not-allowed items-center justify-center rounded-lg border border-[#E8EFED] text-[#B8C8C3]">
                                <i data-lucide="chevron-right" class="h-4 w-4"></i>
                            </span>
                        @endif
                    </div>
                </div>
            @endif

        @else

            {{-- Estado vacío --}}
            <div class="px-6 py-14 text-center">
                <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-2xl bg-[#DDF3EE] text-[#0B3A4A]">
                    <i data-lucide="users-round" class="h-8 w-8"></i>
                </div>

                <h3 class="text-lg font-bold text-[#0B3A4A]">Todavía no tienes personas registradas</h3>
                <p class="mx-auto mt-2 max-w-md text-sm text-[#4A636C]">
                    Comienza agregando las personas relacionadas con tus préstamos, deudas u otras obligaciones.
                </p>

                <a href="{{ route('personas.create') }}"
                    class="mt-6 inline-flex items-center justify-center gap-2 rounded-xl bg-[#0B3A4A] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#124D5F]">
                    <i data-lucide="user-plus" class="h-5 w-5"></i>
                    Registrar primera persona
                </a>
            </div>

        @endif
    </div>
</div>

{{-- Modales --}}
@include('layouts.components.personas.ver')
@include('layouts.components.personas.eliminar')

{{-- Búsqueda y funcionamiento de los modales --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {

        // Búsqueda de personas
        const buscador = document.getElementById('buscarPersona');
        const limpiarBusqueda = document.getElementById('limpiarBusqueda');
        const sinResultados = document.getElementById('sinResultados');

        function filtrarPersonas() {
            if (!buscador) return;

            const busqueda = buscador.value.toLowerCase().trim();
            const filas = document.querySelectorAll('.fila-persona');
            const tarjetas = document.querySelectorAll('.tarjeta-persona');
            let encontrados = 0;

            filas.forEach(fila => {
                const coincide = fila.textContent.toLowerCase().includes(busqueda);

                fila.classList.toggle('hidden', !coincide);

                if (coincide) {
                    encontrados++;
                }
            });

            tarjetas.forEach(tarjeta => {
                const coincide = tarjeta.textContent.toLowerCase().includes(busqueda);
                tarjeta.classList.toggle('hidden', !coincide);
            });

            if (sinResultados) {
                sinResultados.classList.toggle('hidden', encontrados > 0 || !busqueda);
            }
        }

        if (buscador && limpiarBusqueda) {
            buscador.addEventListener('input', filtrarPersonas);

            limpiarBusqueda.addEventListener('click', function () {
                buscador.value = '';
                filtrarPersonas();
                buscador.focus();
            });
        }

        // Modales
        const modalVer = document.getElementById('modalVer');
        const modalEliminar = document.getElementById('modalEliminar');
        let formularioEliminar = null;

        // Abrir modal de información
        document.querySelectorAll('.btn-ver').forEach(boton => {
            boton.addEventListener('click', function () {
                const nombre = this.dataset.nombre;

                document.getElementById('verId').textContent = `ID #${String(this.dataset.id).padStart(3, '0')}`;
                document.getElementById('verInicial').textContent = nombre.charAt(0).toUpperCase();
                document.getElementById('verNombre').textContent = nombre;
                document.getElementById('verTelefono').textContent = this.dataset.telefono || 'No registrado';
                document.getElementById('verCorreo').textContent = this.dataset.correo || 'No registrado';
                document.getElementById('verObservaciones').textContent = this.dataset.observaciones || 'Sin observaciones registradas.';

                modalVer.classList.remove('hidden');
                modalVer.classList.add('flex');
            });
        });

        // Cerrar modal de información
        document.querySelectorAll('.cerrar-modal').forEach(boton => {
            boton.addEventListener('click', function () {
                modalVer.classList.add('hidden');
                modalVer.classList.remove('flex');
            });
        });

        // Abrir modal de eliminación
        document.querySelectorAll('.form-eliminar').forEach(formulario => {
            formulario.addEventListener('submit', function (evento) {
                evento.preventDefault();

                formularioEliminar = this;
                document.getElementById('nombreEliminar').textContent = this.dataset.nombre;

                modalEliminar.classList.remove('hidden');
                modalEliminar.classList.add('flex');
            });
        });

        // Cancelar eliminación
        document.getElementById('cancelarEliminar').addEventListener('click', function () {
            modalEliminar.classList.add('hidden');
            modalEliminar.classList.remove('flex');
            formularioEliminar = null;
        });

        // Confirmar eliminación
        document.getElementById('confirmarEliminar').addEventListener('click', function () {
            if (formularioEliminar) {
                formularioEliminar.submit();
            }
        });

        // Cerrar modales al hacer clic fuera
        [modalVer, modalEliminar].forEach(modal => {
            modal.addEventListener('click', function (evento) {
                if (evento.target === modal) {
                    modal.classList.add('hidden');
                    modal.classList.remove('flex');

                    if (modal === modalEliminar) {
                        formularioEliminar = null;
                    }
                }
            });
        });

        // Cerrar modales con Escape
        document.addEventListener('keydown', function (evento) {
            if (evento.key === 'Escape') {
                modalVer.classList.add('hidden');
                modalVer.classList.remove('flex');
                modalEliminar.classList.add('hidden');
                modalEliminar.classList.remove('flex');
                formularioEliminar = null;
            }
        });
    });
</script>
@endsection
