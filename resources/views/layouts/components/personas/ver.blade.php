{{-- Modal para ver persona --}}
<div id="modalVer" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#0B3A4A]/40 px-4 py-6">
    <div class="w-full max-w-lg overflow-hidden rounded-2xl bg-white shadow-xl">

        {{-- Encabezado --}}
        <div class="flex items-start justify-between border-b border-[#E8EFED] px-6 py-5">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wide text-[#12A594]">Detalle de la persona</p>
                <div class="mt-3 flex items-center gap-5">
                    <div id="verInicial" class="flex h-12 w-12 items-center justify-center rounded-full bg-[#DDF3EE] text-lg font-bold text-[#0B3A4A]"></div>
                    <h3 id="verNombre" class="font-bold text-[#0B3A4A]"></h3>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <span id="verId" class="rounded-lg bg-[#F5F7F6] px-3 py-1.5 text-xs font-semibold text-[#718681]"></span>
                <button type="button" class="cerrar-modal rounded-lg p-2 text-[#718681] transition hover:bg-[#F5F7F6] hover:text-[#0B3A4A]">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>
        </div>

        {{-- Información --}}
        <div class="space-y-5 p-6">
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-xl bg-[#F8FBFA] p-4 text-center">
                    <p class="mb-2 text-xs font-semibold text-[#8BA19B]">Teléfono</p>
                    <p id="verTelefono" class="break-words text-sm font-medium text-[#0B3A4A]"></p>
                </div>

                <div class="rounded-xl bg-[#F8FBFA] p-4 text-center">
                    <p class="mb-2 text-xs font-semibold text-[#8BA19B]">Correo electrónico</p>
                    <p id="verCorreo" class="break-all text-sm font-medium text-[#0B3A4A]"></p>
                </div>
            </div>

            <div class="rounded-xl bg-[#F8FBFA] p-4">
                <p class="mb-2 text-xs font-semibold text-[#8BA19B]">Observaciones</p>
                <p id="verObservaciones" class="whitespace-pre-line break-words text-sm leading-relaxed text-[#4A636C]"></p>
            </div>
        </div>
    </div>
</div>
