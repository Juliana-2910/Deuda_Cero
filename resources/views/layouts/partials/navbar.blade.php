@php
    $ruta = fn ($nombre) => \Illuminate\Support\Facades\Route::has($nombre) ? route($nombre) : '#';

    $enlaces = [
        ['texto' => 'Inicio',        'icono' => 'layout-dashboard', 'url' => url('/'),                    'activo' => request()->is('/') || request()->routeIs('dashboard')],
        ['texto' => 'Personas',      'icono' => 'users',            'url' => $ruta('personas.index'),     'activo' => request()->routeIs('personas.*')],
        ['texto' => 'Obligaciones',  'icono' => 'file-text',        'url' => $ruta('obligaciones.index'), 'activo' => request()->routeIs('obligaciones.*')],
        ['texto' => 'Cuotas',        'icono' => 'calendar',         'url' => $ruta('cuotas.index'),       'activo' => request()->routeIs('cuotas.*')],
        ['texto' => 'Abonos',        'icono' => 'wallet',           'url' => $ruta('abonos.index'),       'activo' => request()->routeIs('abonos.*')],
    ];

    $fechaHoy = ucfirst(now()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY'));
@endphp

<!-- Barra de navegación -->
<header class="border-b border-[#E3EAE8] bg-white">
    <div class="mx-auto max-w-[1200px] px-5 sm:px-8">

        <div class="flex items-center justify-between gap-6 py-3">
            <a href="{{ url('/') }}" aria-label="Deuda Cero, inicio" class="flex shrink-0 items-center">
                {{-- Guarda el logo en public/images/logo.png --}}
                <img src="{{ asset('images/logo.png') }}"
                    alt="Deuda Cero. Controla, organiza, cumple"
                    class="h-11 w-[130px] object-contain sm:h-[50px] sm:w-[150px]">
            </a>

            {{-- Enlaces: tablet y computador --}}
            <nav aria-label="Principal" class="hidden items-center gap-1 md:flex">
                @foreach ($enlaces as $e)
                    <a href="{{ $e['url'] }}"
                        @if ($e['activo']) aria-current="page" @endif
                        class="flex items-center gap-2 rounded-full px-4 py-2.5 text-sm transition
                            {{ $e['activo'] ? 'bg-[#DDF3EE] font-bold text-[#0B3A4A]' : 'font-semibold text-[#4A636C] hover:bg-[#F5F7F6]' }}">
                        <i data-lucide="{{ $e['icono'] }}" class="size-[18px]"></i>
                        {{ $e['texto'] }}
                    </a>
                @endforeach
            </nav>

            <p class="hidden shrink-0 text-[13px] text-[#4A636C] lg:block">{{ $fechaHoy }}</p>

            {{-- Botón de menú: celular --}}
            <button type="button" aria-label="Abrir menú" aria-controls="menu-movil" aria-expanded="false"
                    onclick="const m = document.getElementById('menu-movil'); const abierto = m.classList.toggle('hidden') === false; this.setAttribute('aria-expanded', abierto);"
                    class="flex size-11 items-center justify-center rounded-xl border border-[#E3EAE8] transition hover:bg-[#F5F7F6] md:hidden">
                <i data-lucide="menu" class="size-5"></i>
            </button>
        </div>

        {{-- Menú desplegable: celular --}}
        <nav id="menu-movil" aria-label="Principal" class="hidden flex-col gap-1 pb-3 md:hidden [&:not(.hidden)]:flex">
            @foreach ($enlaces as $e)
                <a href="{{ $e['url'] }}"
                    @if ($e['activo']) aria-current="page" @endif
                    class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm
                        {{ $e['activo'] ? 'bg-[#DDF3EE] font-bold text-[#0B3A4A]' : 'font-semibold text-[#4A636C] hover:bg-[#F5F7F6]' }}">
                    <i data-lucide="{{ $e['icono'] }}" class="size-[18px]"></i>
                    {{ $e['texto'] }}
                </a>
            @endforeach
        </nav>

    </div>
</header>
