@extends('layouts.app')

@section('title', 'Editar persona · Deuda Cero')

@section('content')
<div class="mx-auto w-full max-w-4xl px-4 py-6 sm:px-6 sm:py-8 lg:px-8">

    {{-- Encabezado --}}
    <div class="mb-7 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#0B3A4A] sm:text-3xl">Editar persona</h1>
            <p class="mt-2 text-sm leading-relaxed text-[#718681]">Actualiza la información de la persona registrada.</p>
        </div>

        <a href="{{ route('personas.index') }}"
            class="inline-flex items-center gap-2 text-sm font-medium text-[#4A636C] transition hover:text-[#12A594]">
            <i data-lucide="arrow-left" class="h-4 w-4"></i>
            Volver al listado
        </a>
    </div>

    {{-- Formulario --}}
    <div class="overflow-hidden rounded-2xl border border-[#E5EEEA] bg-white shadow-sm">

        <div class="border-b border-[#EDF2F0] px-5 py-5 sm:px-8">
            <h2 class="text-base font-semibold text-[#0B3A4A]">Información personal</h2>
            <p class="mt-1 text-sm leading-relaxed text-[#91A5A0]">Modifica los campos que necesites actualizar.</p>
        </div>

        <form action="{{ route('personas.update', $persona->id) }}" method="POST" class="space-y-6 p-5 sm:p-8">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-x-6 gap-y-5 sm:grid-cols-2">

                {{-- Nombre --}}
                <div>
                    <label for="nombre" class="mb-2 block text-sm font-medium text-[#36545A]">
                        Nombre completo <span class="text-[#D9655B]">*</span>
                    </label>
                    <input
                        type="text"
                        id="nombre"
                        name="nombre"
                        value="{{ old('nombre', $persona->nombre) }}"
                        maxlength="150"
                        required
                        placeholder="Nombre y apellidos"
                        class="w-full rounded-xl border border-[#DCE8E4] bg-[#FAFCFB] px-4 py-3 text-sm text-[#0B3A4A] outline-none transition placeholder:text-[#A3B5B0] focus:border-[#12A594] focus:bg-white focus:ring-2 focus:ring-[#DDF3EE]"
                    >
                    @error('nombre')
                        <p class="mt-1.5 text-xs text-[#D9655B]">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Teléfono --}}
                <div>
                    <label for="telefono" class="mb-2 block text-sm font-medium text-[#36545A]">
                        Teléfono
                    </label>
                    <input
                        type="text"
                        id="telefono"
                        name="telefono"
                        value="{{ old('telefono', $persona->telefono) }}"
                        maxlength="20"
                        placeholder="Número de contacto"
                        class="w-full rounded-xl border border-[#DCE8E4] bg-[#FAFCFB] px-4 py-3 text-sm text-[#0B3A4A] outline-none transition placeholder:text-[#A3B5B0] focus:border-[#12A594] focus:bg-white focus:ring-2 focus:ring-[#DDF3EE]"
                    >
                    @error('telefono')
                        <p class="mt-1.5 text-xs text-[#D9655B]">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Correo --}}
                <div>
                    <label for="correo" class="mb-2 block text-sm font-medium text-[#36545A]">
                        Correo electrónico
                    </label>
                    <input
                        type="email"
                        id="correo"
                        name="correo"
                        value="{{ old('correo', $persona->correo) }}"
                        maxlength="150"
                        placeholder="correo@ejemplo.com"
                        class="w-full rounded-xl border border-[#DCE8E4] bg-[#FAFCFB] px-4 py-3 text-sm text-[#0B3A4A] outline-none transition placeholder:text-[#A3B5B0] focus:border-[#12A594] focus:bg-white focus:ring-2 focus:ring-[#DDF3EE]"
                    >
                    @error('correo')
                        <p class="mt-1.5 text-xs text-[#D9655B]">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Observaciones --}}
                <div>
                    <label for="observaciones" class="mb-2 block text-sm font-medium text-[#36545A]">
                        Observaciones
                    </label>
                    <textarea
                        id="observaciones"
                        name="observaciones"
                        rows="3"
                        placeholder="Información adicional..."
                        class="w-full resize-y rounded-xl border border-[#DCE8E4] bg-[#FAFCFB] px-4 py-3 text-sm text-[#0B3A4A] outline-none transition placeholder:text-[#A3B5B0] focus:border-[#12A594] focus:bg-white focus:ring-2 focus:ring-[#DDF3EE]"
                    >{{ old('observaciones', $persona->observaciones) }}</textarea>
                    @error('observaciones')
                        <p class="mt-1.5 text-xs text-[#D9655B]">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            {{-- Botones --}}
            <div class="flex flex-col-reverse gap-3 border-t border-[#EDF2F0] pt-6 sm:flex-row sm:justify-end">
                <a href="{{ route('personas.index') }}"
                    class="inline-flex w-full items-center justify-center rounded-xl border border-[#DCE8E4] px-6 py-3 text-sm font-medium text-[#526B66] transition hover:bg-[#F5F7F6] sm:w-auto">
                    Cancelar
                </a>

                <button type="submit"
                    class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#0B3A4A] px-7 py-3 text-sm font-semibold text-white transition hover:bg-[#0E8F81] sm:w-auto">
                    Actualizar persona
                </button>
            </div>

        </form>
    </div>
</div>
@endsection
