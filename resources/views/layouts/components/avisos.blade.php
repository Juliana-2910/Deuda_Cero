@php
    $avisos = [
        'registrar' => ['#E8F7F2', '#12A594', '#087F70', 'check-circle'],
        'actualizar' => ['#FFF8E9', '#E8B65C', '#9A6A16', 'refresh-cw'],
        'eliminar' => ['#FBECEA', '#D9655B', '#B94B43', 'trash-2'],
        'alertar' => ['#FFF8E9', '#E8B65C', '#9A6A16', 'alert-triangle'],
        'error' => ['#FBECEA', '#D9655B', '#B94B43', 'x-circle'],
    ];
@endphp

<div class="fixed right-4 top-20 z-[100] flex w-[calc(100%-2rem)] max-w-sm flex-col gap-3">        @foreach ($avisos as $tipo => $estilo)
        @if (session($tipo))
            <div class="aviso flex items-center gap-3 rounded-xl border-l-4 p-4 shadow-lg"
                style="background:{{ $estilo[0] }};border-color:{{ $estilo[1] }};color:{{ $estilo[2] }}">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full" style="background:{{ $estilo[1] }}20">
                    <i data-lucide="{{ $estilo[3] }}" class="h-5 w-5"></i>
                </div>
                <p class="flex-1 text-sm font-semibold">{{ session($tipo) }}</p>
                <button onclick="cerrarAviso(this)" class="shrink-0 rounded-lg p-1 hover:bg-black/5" aria-label="Cerrar">
                    <i data-lucide="x" class="h-4 w-4"></i>
                </button>
            </div>
        @endif
    @endforeach
</div>

<script>
    function cerrarAviso(boton) {
        const aviso = boton.closest('.aviso');
        aviso.style.opacity = '0';
        setTimeout(() => aviso.remove(), 300);
    }

    document.querySelectorAll('.aviso').forEach(aviso => {
        setTimeout(() => {
            if (aviso.isConnected) {
                aviso.style.transition = 'opacity .3s';
                aviso.style.opacity = '0';
                setTimeout(() => aviso.remove(), 300);
            }
        }, 3000);
    });
</script>
