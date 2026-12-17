<!DOCTYPE html>
<html lang="es">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        <title>@yield('title', 'Deuda Cero')</title>

        <!-- Tipografía -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

        <!-- Estilos y JavaScript -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>

    <body class="min-h-screen flex flex-col bg-[#F5F7F6] font-sans">

        @include('layouts.partials.navbar')
        @include('layouts.components.avisos')

        <main class="flex-grow">
            @yield('content')

        </main>

        <!-- Footer -->
        <footer class="border-t border-[#C9E6DF] bg-[#DDF3EE]">
            <div class="mx-auto flex max-w-[1200px] flex-col gap-5 px-6 py-7 md:px-8 md:py-8">

                <div class="flex flex-col items-center gap-4 text-center md:flex-row md:items-start md:justify-between md:text-left">
                    <div>
                        <p class="text-lg font-extrabold text-[#0B3A4A]">Deuda Cero</p>
                        <p class="text-sm text-[#4A636C]">Controla <span class="text-[#E8B65C]">•</span> Organiza <span class="text-[#E8B65C]">•</span> Cumple</p>
                    </div>

                    <div class="md:text-right">
                        <p class="text-sm font-semibold text-[#0B3A4A]">Desarrollado por Juliana Alvarez López</p>
                        <p class="text-sm text-[#4A636C]">
                            <a href="mailto:juliana.loal29@gmail.com" class="transition-colors hover:text-[#0B3A4A] hover:underline">
                                (juliana.loal29@gmail.com)
                            </a>
                        </p>
                    </div>
                </div>

                <div class="flex flex-col items-center gap-1 border-t border-[#C9E6DF] pt-4 text-[13px] text-[#4A636C] md:flex-row md:justify-between">
                    <span>© {{ date('Y') }} Deuda Cero. Todos los derechos reservados.</span>
                    <span>Versión 1.0</span>
                </div>

            </div>
        </footer>

    </body>

</html>
