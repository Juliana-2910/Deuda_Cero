@extends('layouts.app')

@section('title', 'Inicio · Deuda Cero')

@section('content')

@php
    $resumen = [
        'nombre'        => '',
        'saldo'         => 0,
        'pagado'        => 0,
        'total'         => 0,
        'obligaciones'  => 0,
        'mes_nombre'    => ucfirst(now()->locale('es')->translatedFormat('F Y')),
        'mes_abonado'   => 0,
        'mes_por_pagar' => 0,
        'mes_cuotas'    => 0,
        'vencidas'      => 0,
        'proximas'      => 0,
    ];

    $vencida = [];

    $vencimientos = [];

    $obligaciones = [];

    $abonos = [];

    // ---------- Ayudas de la vista ----------
    $cop = fn ($v) => '$ ' . number_format($v, 0, ',', '.');

    $ruta = fn ($nombre) => \Illuminate\Support\Facades\Route::has($nombre) ? route($nombre) : '#';

    $pctTotal = $resumen['total'] > 0 ? (int) round($resumen['pagado'] / $resumen['total'] * 100) : 0;
    $mesTotal = $resumen['mes_abonado'] + $resumen['mes_por_pagar'];
    $pctMes   = $mesTotal > 0 ? (int) round($resumen['mes_abonado'] / $mesTotal * 100) : 0;

    $fechaHoy = ucfirst(now()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY'));

    $estilos = [
        'vencida' => ['fondo' => 'bg-[#FBECEA]', 'punto' => 'bg-[#D9655B]'],
        'pronto'  => ['fondo' => 'bg-[#FAF0DD]', 'punto' => 'bg-[#E8B65C]'],
        'normal'  => ['fondo' => 'bg-[#DDF3EE]', 'punto' => 'bg-[#12A594]'],
    ];

    $resumenTexto = [];
    if ($resumen['vencidas'] > 0) {
        $resumenTexto[] = $resumen['vencidas'] . ($resumen['vencidas'] === 1 ? ' cuota vencida' : ' cuotas vencidas');
    }
    if ($resumen['proximas'] > 0) {
        $resumenTexto[] = $resumen['proximas'] . ' por vencer en los próximos 15 días';
    }
@endphp

<div class="mx-auto flex w-full max-w-[1200px] flex-col gap-6 px-5 py-6 text-[#0B3A4A] sm:px-8 sm:py-8">

    {{-- ===================== SALUDO + ACCESOS RÁPIDOS ===================== --}}
    <section class="flex flex-col gap-5 md:flex-row md:items-end md:justify-between">
        <div>
            <p class="mb-1 text-[13px] text-[#4A636C] lg:hidden">{{ $fechaHoy }}</p>
            <h1 class="text-[28px] font-extrabold leading-9 tracking-tight sm:text-[32px] sm:leading-10">
                Hola, {{ $resumen['nombre'] }}
            </h1>
            <p class="mt-1.5 text-[15px] leading-[22px] text-[#4A636C] sm:text-base sm:leading-6">
                @if (count($resumenTexto))
                    Tienes {{ implode(' y ', $resumenTexto) }}.
                @else
                    Estás al día. No tienes cuotas vencidas ni por vencer pronto.
                @endif
            </p>
        </div>

        <div class="grid grid-cols-2 gap-3 sm:flex sm:flex-wrap">
            <a href="{{ $ruta('abonos.create') }}"
                class="col-span-2 flex h-12 items-center justify-center gap-2 rounded-xl bg-[#E8B65C] px-5 text-[15px] font-bold transition hover:brightness-95 sm:col-span-1 sm:text-sm">
                <i data-lucide="plus" class="size-[18px]"></i>
                Registrar abono
            </a>
            <a href="{{ $ruta('obligaciones.create') }}"
                class="flex h-12 items-center justify-center gap-2 rounded-xl border border-[#E3EAE8] bg-white px-3 text-[13px] font-semibold transition hover:bg-[#F5F7F6] sm:px-[18px] sm:text-sm">
                <i data-lucide="file-plus" class="size-4 sm:size-[18px]"></i>
                Nueva obligación
            </a>
            <a href="{{ $ruta('personas.create') }}"
                class="flex h-12 items-center justify-center gap-2 rounded-xl border border-[#C9E6DF] bg-[#DDF3EE] px-3 text-[13px] font-semibold transition hover:brightness-[0.97] sm:px-[18px] sm:text-sm">
                <i data-lucide="user-plus" class="size-4 sm:size-[18px]"></i>
                Nueva persona
            </a>
        </div>
    </section>

    {{-- ===================== ALERTA DE VENCIDAS (solo si hay) ===================== --}}
    @if ($resumen['vencidas'] > 0)
        <div role="status"
                class="flex flex-col gap-3 rounded-2xl border border-[#F1CDC9] bg-[#FBECEA] p-4 sm:flex-row sm:items-center sm:gap-4 sm:px-5">
            <div class="flex flex-1 items-start gap-3 sm:items-center sm:gap-4">
                <span class="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#D9655B] text-white sm:size-10">
                    <i data-lucide="circle-alert" class="size-[18px] sm:size-5"></i>
                </span>
                <div class="min-w-0">
                    <p class="text-[15px] font-bold leading-[22px]">
                        {{ $resumen['vencidas'] }} {{ $resumen['vencidas'] === 1 ? 'cuota vencida' : 'cuotas vencidas' }} · {{ $cop($vencida['valor']) }}
                    </p>
                    <p class="text-[13px] leading-[18px] text-[#4A636C] sm:text-sm sm:leading-5">
                        {{ $vencida['persona'] }} · {{ $vencida['detalle'] }} · {{ $vencida['cuando'] }}
                    </p>
                </div>
            </div>
            <a href="{{ $ruta('abonos.create') }}"
                class="flex h-10 items-center justify-center rounded-[10px] border border-[#F1CDC9] bg-white px-[18px] text-sm font-bold transition hover:bg-[#F5F7F6]">
                Abonar ahora
            </a>
        </div>
    @endif

    {{-- ===================== SALDO PENDIENTE + ESTE MES ===================== --}}
    <div class="grid gap-6 lg:grid-cols-12">

        <section class="flex flex-col gap-5 rounded-[20px] border border-[#E3EAE8] bg-white p-6 sm:gap-6 sm:rounded-3xl sm:p-8 lg:col-span-7">
            <div>
                <p class="text-xs font-bold uppercase leading-5 tracking-wider text-[#4A636C] sm:text-[13px]">Saldo pendiente</p>
                <p class="mt-1 text-[40px] font-extrabold leading-[48px] tracking-tighter sm:text-[56px] sm:leading-[64px]">
                    {{ $cop($resumen['saldo']) }}
                </p>
                <p class="text-sm leading-5 text-[#4A636C]">
                    en {{ $resumen['obligaciones'] }} {{ $resumen['obligaciones'] === 1 ? 'obligación activa' : 'obligaciones activas' }}
                </p>
            </div>

            <div>
                <div class="mb-2.5 flex justify-between gap-3 text-sm leading-5">
                    <span class="font-bold">Llevas pagado el {{ $pctTotal }} %</span>
                    <span class="text-[#4A636C]">Meta: $ 0</span>
                </div>
                <div role="progressbar" aria-label="Avance total de pagos" aria-valuenow="{{ $pctTotal }}" aria-valuemin="0" aria-valuemax="100"
                        class="h-3.5 overflow-hidden rounded-full bg-[#DDF3EE]">
                    <div class="h-full rounded-full bg-[#12A594]" style="width: {{ $pctTotal }}%"></div>
                </div>
            </div>

            <div class="grid grid-cols-2 gap-4 border-t border-[#E3EAE8] pt-5 sm:flex sm:flex-wrap sm:gap-x-12 sm:gap-y-6 sm:pt-6">
                <div>
                    <p class="text-[13px] leading-5 text-[#4A636C]">Total pagado</p>
                    <p class="mt-0.5 text-[17px] font-bold leading-[26px] sm:text-[22px] sm:leading-[30px]">{{ $cop($resumen['pagado']) }}</p>
                </div>
                <div>
                    <p class="text-[13px] leading-5 text-[#4A636C]">Total de las obligaciones</p>
                    <p class="mt-0.5 text-[17px] font-bold leading-[26px] sm:text-[22px] sm:leading-[30px]">{{ $cop($resumen['total']) }}</p>
                </div>
            </div>
        </section>

        <section class="flex flex-col justify-between gap-5 rounded-[20px] border border-[#E3EAE8] bg-white p-6 sm:gap-6 sm:rounded-3xl sm:p-8 lg:col-span-5">
            <div class="flex items-center gap-3">
                <span class="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#DDF3EE] sm:size-11">
                    <i data-lucide="calendar" class="size-[18px] sm:size-5"></i>
                </span>
                <div>
                    <p class="text-xs font-bold uppercase leading-[18px] tracking-wider text-[#4A636C] sm:text-[13px] sm:leading-5">Este mes</p>
                    <p class="text-base font-bold leading-[22px] sm:text-lg sm:leading-6">{{ $resumen['mes_nombre'] }}</p>
                </div>
            </div>

            <div>
                <p class="text-[32px] font-extrabold leading-10 tracking-tight sm:text-4xl sm:leading-[44px]">{{ $cop($resumen['mes_por_pagar']) }}</p>
                <p class="text-sm leading-5 text-[#4A636C]">
                    por pagar en {{ $resumen['mes_cuotas'] }} {{ $resumen['mes_cuotas'] === 1 ? 'cuota' : 'cuotas' }}
                </p>
            </div>

            <div>
                <div class="mb-2.5 flex justify-between gap-3 text-[13px] leading-5 sm:text-sm">
                    <span class="font-bold">Abonado {{ $cop($resumen['mes_abonado']) }}</span>
                    <span class="text-[#4A636C]">de {{ $cop($mesTotal) }}</span>
                </div>
                <div role="progressbar" aria-label="Avance de pagos del mes" aria-valuenow="{{ $pctMes }}" aria-valuemin="0" aria-valuemax="100"
                    class="h-2.5 overflow-hidden rounded-full bg-[#DDF3EE]">
                    <div class="h-full rounded-full bg-[#12A594]" style="width: {{ $pctMes }}%"></div>
                </div>
            </div>
        </section>
    </div>

    {{-- ===================== PRÓXIMOS VENCIMIENTOS + OBLIGACIONES ===================== --}}
    <div class="grid gap-6 lg:grid-cols-12">

        {{-- ---------- Próximos vencimientos ---------- --}}
        <section class="min-w-0 lg:col-span-7">
            <div class="mb-3 flex items-baseline justify-between gap-3 md:mb-0 md:items-center md:rounded-t-3xl md:border md:border-b-0 md:border-[#E3EAE8] md:bg-white md:px-6 md:pb-4 md:pt-6">
                <div>
                    <h2 class="text-lg font-bold leading-7 md:leading-6">Próximos vencimientos</h2>
                    <p class="hidden text-[13px] leading-5 text-[#4A636C] md:block">Lo vencido y lo que vence en los próximos 15 días</p>
                </div>
                <a href="{{ $ruta('cuotas.index') }}" class="flex items-center gap-1 text-sm font-bold">
                    Ver cuotas <i data-lucide="chevron-right" class="hidden size-4 md:block"></i>
                </a>
            </div>

            {{-- Tabla: tablet y computador --}}
            <div class="hidden rounded-b-3xl border border-t-0 border-[#E3EAE8] bg-white px-6 pb-6 md:block">
                <table class="w-full">
                    <thead>
                        <tr class="text-left text-xs uppercase tracking-wider text-[#4A636C]">
                            <th scope="col" class="w-[13%] border-b border-[#E3EAE8] px-3 py-2.5 font-bold">Fecha</th>
                            <th scope="col" class="w-[33%] border-b border-[#E3EAE8] px-3 py-2.5 font-bold">Persona</th>
                            <th scope="col" class="w-[19%] border-b border-[#E3EAE8] px-3 py-2.5 font-bold">Estado</th>
                            <th scope="col" class="w-[17%] border-b border-[#E3EAE8] px-3 py-2.5 text-right font-bold">Valor</th>
                            <th scope="col" class="w-[18%] border-b border-[#E3EAE8] px-3 py-2.5 text-right font-bold">Acción</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($vencimientos as $v)
                            @php $e = $estilos[$v['estado']]; @endphp
                            <tr class="group">
                                <td class="border-b border-[#E3EAE8] px-3 py-3.5 align-middle group-last:border-b-0">
                                    <div class="flex size-11 flex-col items-center justify-center rounded-xl {{ $e['fondo'] }}">
                                        <span class="text-base font-extrabold leading-[18px]">{{ $v['dia'] }}</span>
                                        <span class="text-[11px] font-bold leading-3 tracking-wider text-[#4A636C]">{{ $v['mes'] }}</span>
                                    </div>
                                </td>
                                <th scope="row" class="border-b border-[#E3EAE8] px-3 py-3.5 text-left align-middle font-normal group-last:border-b-0">
                                    <div class="text-sm font-bold leading-5">{{ $v['persona'] }}</div>
                                    <div class="text-[13px] leading-[18px] text-[#4A636C]">{{ $v['detalle'] }}</div>
                                </th>
                                <td class="border-b border-[#E3EAE8] px-3 py-3.5 align-middle group-last:border-b-0">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-bold leading-4 {{ $e['fondo'] }}">
                                        <span class="size-1.5 rounded-full {{ $e['punto'] }}"></span>{{ $v['texto'] }}
                                    </span>
                                </td>
                                <td class="border-b border-[#E3EAE8] px-3 py-3.5 text-right align-middle text-[15px] font-bold group-last:border-b-0">{{ $cop($v['valor']) }}</td>
                                <td class="border-b border-[#E3EAE8] px-3 py-3.5 text-right align-middle group-last:border-b-0">
                                    <a href="{{ $ruta('abonos.create') }}"
                                        class="inline-flex h-9 items-center rounded-[10px] px-3.5 text-[13px] font-bold transition
                                            {{ $v['estado'] === 'vencida' ? 'bg-[#E8B65C] hover:brightness-95' : 'border border-[#E3EAE8] bg-white hover:bg-[#F5F7F6]' }}">
                                        Abonar
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-3 py-8 text-center text-sm text-[#4A636C]">No tienes cuotas por vencer en los próximos 15 días.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Tarjetas: celular --}}
            <div class="flex flex-col gap-2.5 md:hidden">
                @forelse ($vencimientos as $v)
                    @php $e = $estilos[$v['estado']]; @endphp
                    <div class="flex flex-col gap-3 rounded-2xl border border-[#E3EAE8] bg-white p-4">
                        <div class="flex items-center gap-3">
                            <div class="flex size-11 shrink-0 flex-col items-center justify-center rounded-xl {{ $e['fondo'] }}">
                                <span class="text-base font-extrabold leading-[18px]">{{ $v['dia'] }}</span>
                                <span class="text-[11px] font-bold leading-3 tracking-wider text-[#4A636C]">{{ $v['mes'] }}</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-bold leading-5">{{ $v['persona'] }}</p>
                                <p class="text-[13px] leading-[18px] text-[#4A636C]">{{ $v['detalle'] }}</p>
                            </div>
                            <p class="text-[15px] font-bold leading-5">{{ $cop($v['valor']) }}</p>
                        </div>
                        <div class="flex items-center justify-between gap-3 border-t border-[#E3EAE8] pt-3">
                            <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-bold leading-4 {{ $e['fondo'] }}">
                                <span class="size-1.5 rounded-full {{ $e['punto'] }}"></span>{{ $v['texto'] }}
                            </span>
                            <a href="{{ $ruta('abonos.create') }}"
                                class="inline-flex h-9 items-center rounded-[10px] px-4 text-[13px] font-bold transition
                                    {{ $v['estado'] === 'vencida' ? 'bg-[#E8B65C] hover:brightness-95' : 'border border-[#E3EAE8] bg-white hover:bg-[#F5F7F6]' }}">
                                Abonar
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="rounded-2xl border border-[#E3EAE8] bg-white p-6 text-center text-sm text-[#4A636C]">No tienes cuotas por vencer en los próximos 15 días.</p>
                @endforelse
            </div>
        </section>

        {{-- ---------- Obligaciones activas ---------- --}}
        <section class="flex min-w-0 flex-col gap-4 rounded-[20px] border border-[#E3EAE8] bg-white p-5 sm:rounded-3xl sm:p-6 lg:col-span-5">
            <div class="flex items-baseline justify-between gap-3 sm:items-center">
                <div>
                    <h2 class="text-lg font-bold leading-7 sm:leading-6">Obligaciones activas</h2>
                    <p class="hidden text-[13px] leading-5 text-[#4A636C] sm:block">Saldo y avance de cada una</p>
                </div>
                <a href="{{ $ruta('obligaciones.index') }}" class="flex items-center gap-1 text-sm font-bold">
                    Ver todas <i data-lucide="chevron-right" class="hidden size-4 sm:block"></i>
                </a>
            </div>

            <ul class="flex flex-1 flex-col justify-between gap-[18px] sm:gap-4">
                @forelse ($obligaciones as $o)
                    <li>
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <p class="text-sm font-bold leading-5">{{ $o['persona'] }}</p>
                                <p class="text-[13px] leading-[18px] text-[#4A636C]">{{ $o['tipo'] }} · {{ $o['pct'] }} % pagado</p>
                            </div>
                            <p class="shrink-0 text-[15px] font-bold leading-5">{{ $cop($o['saldo']) }}</p>
                        </div>
                        <div role="progressbar" aria-label="Avance {{ $o['persona'] }}" aria-valuenow="{{ $o['pct'] }}" aria-valuemin="0" aria-valuemax="100"
                                class="mt-2.5 h-2 overflow-hidden rounded-full bg-[#DDF3EE]">
                            <div class="h-full rounded-full bg-[#12A594]" style="width: {{ $o['pct'] }}%"></div>
                        </div>
                    </li>
                @empty
                    <li class="py-6 text-center text-sm text-[#4A636C]">Aún no tienes obligaciones registradas.</li>
                @endforelse
            </ul>
        </section>
    </div>

    {{-- ===================== ÚLTIMOS ABONOS ===================== --}}
    <section id="abonos" class="rounded-[20px] border border-[#E3EAE8] bg-white p-5 sm:rounded-3xl sm:p-6">
        <div class="mb-3 flex items-baseline justify-between gap-3 sm:mb-4 sm:items-center">
            <div>
                <h2 class="text-lg font-bold leading-7 sm:leading-6">Últimos abonos</h2>
                <p class="hidden text-[13px] leading-5 text-[#4A636C] sm:block">Para confirmar que tus pagos quedaron registrados</p>
            </div>
            <a href="{{ $ruta('abonos.index') }}" class="flex items-center gap-1 text-sm font-bold">
                Ver todos <i data-lucide="chevron-right" class="hidden size-4 sm:block"></i>
            </a>
        </div>

        {{-- Tabla: tablet y computador --}}
        <table class="hidden w-full md:table">
            <thead>
                <tr class="text-left text-xs uppercase tracking-wider text-[#4A636C]">
                    <th scope="col" class="w-[20%] border-b border-[#E3EAE8] px-3 py-2.5 font-bold">Fecha</th>
                    <th scope="col" class="w-[30%] border-b border-[#E3EAE8] px-3 py-2.5 font-bold">Persona</th>
                    <th scope="col" class="w-[30%] border-b border-[#E3EAE8] px-3 py-2.5 font-bold">Cuota</th>
                    <th scope="col" class="w-[20%] border-b border-[#E3EAE8] px-3 py-2.5 text-right font-bold">Valor abonado</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($abonos as $a)
                    <tr class="group">
                        <td class="border-b border-[#E3EAE8] px-3 py-3.5 align-middle text-sm group-last:border-b-0">
                            <div class="flex items-center gap-3">
                                <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-[#DDF3EE]">
                                    <i data-lucide="check" class="size-3.5"></i>
                                </span>
                                {{ $a['fecha'] }}
                            </div>
                        </td>
                        <th scope="row" class="border-b border-[#E3EAE8] px-3 py-3.5 text-left align-middle text-sm font-bold group-last:border-b-0">{{ $a['persona'] }}</th>
                        <td class="border-b border-[#E3EAE8] px-3 py-3.5 align-middle text-sm text-[#4A636C] group-last:border-b-0">{{ $a['cuota'] }}</td>
                        <td class="border-b border-[#E3EAE8] px-3 py-3.5 text-right align-middle text-[15px] font-bold group-last:border-b-0">{{ $cop($a['valor']) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-3 py-8 text-center text-sm text-[#4A636C]">Todavía no has registrado abonos.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        {{-- Lista: celular --}}
        <ul class="flex flex-col md:hidden">
            @forelse ($abonos as $a)
                <li class="flex items-center gap-3 border-b border-[#E3EAE8] py-3 last:border-b-0">
                    <span class="flex size-7 shrink-0 items-center justify-center rounded-full bg-[#DDF3EE]">
                        <i data-lucide="check" class="size-3.5"></i>
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-bold leading-5">{{ $a['persona'] }}</p>
                        <p class="text-[13px] leading-[18px] text-[#4A636C]">{{ $a['corta'] }} · {{ $a['cuota'] }}</p>
                    </div>
                    <p class="text-[15px] font-bold leading-5">{{ $cop($a['valor']) }}</p>
                </li>
            @empty
                <li class="py-6 text-center text-sm text-[#4A636C]">Todavía no has registrado abonos.</li>
            @endforelse
        </ul>
    </section>

</div>

@endsection
