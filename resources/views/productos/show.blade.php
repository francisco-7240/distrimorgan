<!DOCTYPE html>
<html lang="es">
    <head>

        @include('partials.header')
        @php
            // Título, descripción y URL canónica según la categoría o marca filtrada.
            $nombreFiltro = trim(($categoriaSeleccionada?->nombre ?? '') . ($marcaSeleccionada ? ' ' . $marcaSeleccionada->nombre : ''));
            $tituloCatalogo = $nombreFiltro !== '' ? $nombreFiltro . ' en Neiva' : 'Catálogo de productos';
            $descripcionCatalogo = $nombreFiltro !== ''
                ? 'Compra ' . $nombreFiltro . ' en Distri Morgan, Neiva - Huila. ' . $productos->count() . ' productos disponibles, originales y con garantía. Cotiza en línea o por WhatsApp.'
                : 'Catálogo de Distri Morgan en Neiva, Huila: básculas, impresoras de etiquetas, lectores de código de barras, selladoras y equipos industriales. ' . $productos->count() . ' productos disponibles.';
            $parametrosCanonicos = array_filter([
                'categoria_id' => $categoriaSeleccionada?->id,
                'marca_id' => $marcaSeleccionada?->id,
            ]);
            $canonicalCatalogo = url('/productos') . ($parametrosCanonicos ? '?' . http_build_query($parametrosCanonicos) : '');
            $primeraImagen = $productos->first()?->imagenes->firstWhere('es_portada', true)?->imagen;
        @endphp
        @include('partials.seo', [
            'titulo' => $tituloCatalogo,
            'descripcion' => $descripcionCatalogo,
            'canonical' => $canonicalCatalogo,
            'imagen' => $nombreFiltro !== '' && $primeraImagen ? asset('storage/' . $primeraImagen) : null,
            // Los resultados de búsqueda no se indexan para no duplicar contenido.
            'indexar' => !request()->filled('buscar'),
        ])

        <meta name="csrf-token" content="{{ csrf_token() }}">

    </head>
    <body class="overflow-x-hidden bg-white">

        @include('partials.navbar')

        <!-- Banner -->
        <section class="relative w-full h-64 sm:h-80 md:h-96 bg-cover bg-center overflow-hidden" style="background-image: url('{{ asset('storage/img/banner_mis_productos.jpeg') }}')">
            <!-- Capa oscura -->
            <div class="absolute inset-0 bg-black/70"></div>

            <!-- Contenido -->
            <div class="relative flex min-h-screen items-start pt-28 pb-28 md:pt-44 lg:pt-48">
                <div class="container px-6 lg:px-10 w-full">
                    <!-- Título -->
                    <h1 class="font-black uppercase leading-none text-white text-4xl md:text-7xl">Catálogo <span class="text-primary">Productos</span>
                    </h1>
                </div>
            </div>

        </section>

        <main class="px-5 pb-24 pt-36 sm:px-8 lg:px-12">
            <div class="mx-auto max-w-7xl">
                <div class="mb-10 border-b border-gray-200 pb-6">
                    <p class="mb-2 text-lg font-semibold uppercase tracking-[0.18em] text-primary">Nuestro Catálogo</p>
                    <div class="flex flex-col justify-between gap-4 md:flex-row md:items-end">
                        <div>
                            <p class="mt-2 max-w-xl text-sm text-gray-600">Equipos profesionales para potenciar tu negocio.</p>
                        </div>
                        <p class="text-sm font-medium text-gray-500" id="contadorProductos">{{ $productos->count() }} productos disponibles</p>
                    </div>
                </div>
                
                <div class="mb-6 flex items-center justify-between gap-4">
                    <button
                        type="button"
                        id="abrirFiltros"
                        class="inline-flex items-center gap-2 rounded border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-700 shadow-sm"
                        aria-controls="panelFiltros"
                        aria-expanded="false"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M7 12h10m-7 6h4"/></svg>
                        Filtros
                    </button>
                    <span class="text-sm font-medium text-gray-500">{{ $productos->count() }} productos</span>
                </div>

                <div class="relative">
                    <!-- Filtros -->
                    <div id="panelFiltros" class="fixed inset-y-0 left-0 z-50 hidden w-[min(88vw,320px)] flex-col gap-4 overflow-y-auto bg-gray-100 px-4 py-6 shadow-2xl">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-bold text-gray-800">Filtros</h2>
                            <button type="button" id="cerrarFiltros" class="rounded p-2 text-gray-600 hover:bg-gray-200" aria-label="Cerrar filtros">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 6l12 12M18 6L6 18"/></svg>
                            </button>
                        </div>

                        <!-- Buscador -->
                        <div class="w-full flex flex-col gap-2">
                            <label for="buscadorProductos" class="text-sm font-medium text-gray-700">Buscar producto:</label>
                            <div class="relative w-full">
                                <input type="text" id="buscadorProductos" placeholder="Nombre del producto" class="w-full rounded-lg border border-gray-300 py-3 pl-11 pr-4 focus:ring-primary focus:border-primary">
                                <svg class="w-5 h-5 absolute left-4 top-3.5 text-primary" for="buscadorProductos" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m21 21-4.35-4.35m1.85-5.15a7 7 0 11-14 0a7 7 0 0114 0z"/></svg>
                            </div>
                        </div>

                        <!-- Ordenar -->
                        <div class="w-full flex flex-col gap-2">
                            <label for="orden" class="text-sm font-medium text-gray-700">Ordenar por:</label>
                            <div class="relative w-full">
                                <svg class="w-5 h-5 absolute left-4 top-3.5 text-primary" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-list-ordered"><path d="M11 5h10"/><path d="M11 12h10"/><path d="M11 19h10"/><path d="M4 4h1v5"/><path d="M4 9h2"/><path d="M6.5 20H3.4c0-1 2.6-1.925 2.6-3.5a1.5 1.5 0 0 0-2.6-1.02"/></svg>
                                <select id="orden" name="orden" class="w-full rounded-lg border border-gray-300 py-3 pl-11 pr-4 focus:ring-primary focus:border-primary">
                                    <option value="">Seleccionar...</option>
                                    <option value="recientes">Más recientes</option>
                                    <option value="nombre">Nombre A-Z</option>
                                </select>
                            </div>
                        </div>

                        <!-- Categorías -->
                        <label class="text-sm font-medium text-gray-700">Categorías:</label>
                        <div class="flex h-40 shrink-0 flex-col gap-2 overflow-y-auto pr-1">
                            <!-- Todas -->
                            <button
                                type="button"
                                class="btn-categoria w-full bg-primary text-dark px-4 py-2 rounded-lg font-bold text-sm hover:bg-dark hover:text-white transition text-left"
                                data-categoria-id="todos"
                            >
                                Todas
                            </button>

                            @foreach ($categorias as $categoria)
                                @php $idsCategoria = $categoria->subcategorias->pluck('id')->prepend($categoria->id)->implode(','); @endphp
                                <div class="categoria-grupo">
                                    <div class="flex items-center gap-1">
                                        <button
                                            type="button"
                                            class="btn-categoria min-w-0 flex-1 border px-4 py-2 rounded-lg text-sm font-bold hover:bg-primary hover:text-white transition text-left"
                                            data-categoria-id="{{ $categoria->id }}"
                                            data-categoria-ids="{{ $idsCategoria }}"
                                        >
                                            {{ $categoria->nombre }}
                                        </button>

                                        @if ($categoria->subcategorias->isNotEmpty())
                                            <button
                                                type="button"
                                                class="toggle-subcategorias flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border text-gray-600 transition hover:bg-gray-100"
                                                aria-expanded="false"
                                                aria-label="Mostrar subcategorías de {{ $categoria->nombre }}"
                                            >
                                                <svg class="h-4 w-4 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 9 6 6 6-6" />
                                                </svg>
                                            </button>
                                        @endif
                                    </div>

                                    @if ($categoria->subcategorias->isNotEmpty())
                                        <div class="categoria-subcategorias mt-1 hidden space-y-1 pl-3">
                                            @foreach ($categoria->subcategorias as $subcategoria)
                                                <button
                                                    type="button"
                                                    class="btn-categoria w-full border px-4 py-2 rounded-lg text-sm hover:bg-primary hover:text-white transition text-left"
                                                    data-categoria-id="{{ $subcategoria->id }}"
                                                >
                                                    {{ $subcategoria->nombre }}
                                                </button>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                            @endforeach

                        </div>

                        <!-- Marcas -->
                        <label class="text-sm font-medium text-gray-700">Marcas:</label>
                        <section class="h-40 shrink-0 overflow-y-auto pr-1">
                            <!-- Todas -->
                            <button
                                type="button"
                                class="btn-marca w-full bg-primary text-dark px-4 py-2 rounded-lg font-bold text-sm hover:bg-dark hover:text-white transition text-left"
                                data-marca-id="todos"
                            >
                                Todas
                            </button>

                            @foreach ($marcas as $marca)

                                <button
                                    type="button"
                                    class="btn-marca w-full border px-4 py-2 rounded-lg text-sm font-bold hover:bg-primary hover:text-white transition text-left"
                                    data-marca-id="{{ $marca->id }}"
                                >
                                    {{ $marca->nombre }}
                                </button>

                            @endforeach
                        </section>

                    </div>

                    <div id="fondoFiltros" class="fixed inset-0 z-40 hidden bg-black/40 lg:!hidden" aria-hidden="true"></div>

                    <!-- productos -->
                    <div class="w-full">
                        <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-5 lg:grid-cols-4 xl:grid-cols-5" id="listaProductos" data-max-productos="50">
                            <x-producto-card :productos="$productos"/>
                        </div>

                        <!-- Paginación -->
                        <nav id="paginacionProductos" class="hidden mt-10 flex flex-wrap items-center justify-center gap-2" aria-label="Paginación de productos"></nav>

                        <!-- Sin resultados -->
                        <div id="sinResultados" class="hidden text-center py-16">
                            <i class="bx bx-search-alt-2 text-6xl text-gray-300"></i>

                            <h3 class="text-xl font-black text-dark mt-4">
                                No encontramos productos
                            </h3>

                            <p id="mensajeSinResultados" class="text-gray-500 mt-2">
                                No hay productos que coincidan con tu búsqueda.
                            </p>
                        </div>
                    </div>

                </div>

            </div>
        </main>

        @include('partials.footer')

    </body>
</html>


