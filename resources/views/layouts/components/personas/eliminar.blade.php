{{-- Modal para confirmar eliminación --}}
<div id="modalEliminar" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#0B3A4A]/40 px-4 py-6">
    <div class="w-full max-w-sm rounded-2xl bg-white p-6 text-center shadow-xl">

        <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full bg-[#FBECEA] text-[#D9655B]">
            <i data-lucide="alert-triangle" class="h-7 w-7"></i>
        </div>

        <h2 class="text-lg font-bold text-[#0B3A4A]">
            ¿Eliminar a <span id="nombreEliminar"></span>?
        </h2>

        <p class="mt-2 text-sm leading-relaxed text-[#718681]">
            Esta acción no se puede deshacer.
        </p>

        <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:justify-center">
            <button type="button" id="cancelarEliminar"
                class="rounded-xl border border-[#DDEBE7] px-5 py-2.5 text-sm font-semibold text-[#4A636C] transition hover:bg-[#F5F7F6]">
                Cancelar
            </button>

            <button type="button" id="confirmarEliminar"
                class="rounded-xl bg-[#D9655B] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#C65349]">
                Eliminar
            </button>
        </div>
    </div>
</div>
