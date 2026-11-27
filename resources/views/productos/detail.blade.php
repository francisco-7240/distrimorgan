<!DOCTYPE html>
<html lang="es">
    <head>
        @include('partials.header')
        @php
            // SEO de la ficha: se arma con los datos del producto, sin configurar nada a mano.
            $portadaSeo = $producto->imagenes->firstWhere('es_portada', true) ?? $producto->imagenes->first();
            $imagenSeo = $portadaSeo ? asset('storage/' . $portadaSeo->imagen) : asset('storage/logo/logo_distrimorgan.png');
            $urlProducto = route('producto.detalle', ['producto' => $producto, 'slug' => $producto->slug]);
            $textoDescripcion = trim(strip_tags((string) $producto->descripcion));
            $descripcionSeo = $textoDescripcion !== '' && $textoDescripcion !== $producto->nombre
                ? $textoDescripcion
                : $producto->nombre . ($producto->marca ? ' ' . $producto->marca->nombre : '') . ' en Distri Morgan, Neiva - Huila. Producto original con garantía. Cotiza en línea o por WhatsApp.';

            $productoJsonLd = array_filter([
                '@context' => 'https://schema.org',
                '@type' => 'Product',
                'name' => $producto->nombre,
                'description' => \Illuminate\Support\Str::limit($descripcionSeo, 500),
                'image' => $producto->imagenes->map(fn ($imagen) => asset('storage/' . $imagen->imagen))->values()->all() ?: [$imagenSeo],
                'sku' => (string) $producto->id,
                'url' => $urlProducto,
                'category' => $producto->categoria?->nombre,
                'brand' => $producto->marca ? ['@type' => 'Brand', 'name' => $producto->marca->nombre] : null,
            ]);

            $migasJsonLd = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => array_values(array_filter([
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Inicio', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Productos', 'item' => url('/productos')],
                    $producto->categoria
                        ? ['@type' => 'ListItem', 'position' => 3, 'name' => $producto->categoria->nombre, 'item' => url('/productos') . '?categoria_id=' . $producto->categoria->id]
                        : null,
                    ['@type' => 'ListItem', 'position' => $producto->categoria ? 4 : 3, 'name' => $producto->nombre, 'item' => $urlProducto],
                ])),
            ];
        @endphp
        @include('partials.seo', [
            'titulo' => $producto->nombre . ($producto->marca ? ' ' . $producto->marca->nombre : ''),
            'descripcion' => $descripcionSeo,
            'imagen' => $imagenSeo,
            'tipo' => 'product',
            'canonical' => $urlProducto,
            'jsonLd' => [$productoJsonLd, $migasJsonLd],
        ])

    </head>
    <body class="overflow-x-hidden bg-gray-100">
        @include('partials.navbar')

        <main class="px-5 pb-24 pt-32 sm:px-8 lg:px-12">
            <div class="mx-auto max-w-7xl">
                <a href="{{ route('productos.catalogo') }}" class="relative z-[60] mb-8 inline-flex items-center gap-2 font-semibold text-dark transition hover:text-primary">
                    <i class="bx bx-arrow-back text-xl"></i>
                    Volver al catálogo
                </a>

                @php
                    $imagenPortada = $producto->imagenes->where('es_portada', true)->first();
                    $coloresDisponibles = $producto->productoColores->filter(fn ($productoColor) => !$productoColor->color?->es_predeterminado && (is_null($productoColor->stock) || $productoColor->stock > 0));
                    $productoSinColor = $coloresDisponibles->isEmpty();
                    $stockProducto = $productoSinColor ? $producto->productoColores->first()?->stock : null;

                    // Carrusel: portada primero y luego la galería (las imágenes de color se muestran al elegir el color).
                    $imagenesCarrusel = collect([$imagenPortada])
                        ->merge($producto->imagenes->where('es_portada', false)->whereNull('producto_color_id')->sortBy('orden'))
                        ->filter(fn ($imagen) => $imagen && \Illuminate\Support\Facades\Storage::disk('public')->exists($imagen->imagen))
                        ->map(fn ($imagen) => asset('storage/' . $imagen->imagen))
                        ->values();
                @endphp

                <article data-aos="fade-up" data-producto-card class="overflow-hidden rounded-3xl bg-white shadow-xl">
                    <div class="grid lg:grid-cols-2">
                        <div class="flex min-h-[360px] min-w-0 items-center justify-center bg-gray-50 p-8 lg:min-h-[560px]">
                            @if ($imagenesCarrusel->count() > 1)
                                <!-- Carrusel de imágenes -->
                                <div class="w-full min-w-0">
                                    <div class="swiper productoCarrusel relative">
                                        <div class="swiper-wrapper">
                                            @foreach ($imagenesCarrusel as $indice => $urlImagen)
                                                <div class="swiper-slide flex items-center justify-center">
                                                    <img src="{{ $urlImagen }}" alt="{{ $producto->nombre }} - imagen {{ $indice + 1 }}" class="{{ $indice === 0 ? 'producto-imagen ' : '' }}h-[360px] w-full object-contain lg:h-[460px]" @if ($indice === 0) data-portada="{{ $urlImagen }}" @else loading="lazy" @endif>
                                                </div>
                                            @endforeach
                                        </div>
                                        <button type="button" class="carrusel-anterior absolute left-0 top-1/2 z-10 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl text-dark shadow hover:bg-primary" aria-label="Imagen anterior"><i class="bx bx-chevron-left"></i></button>
                                        <button type="button" class="carrusel-siguiente absolute right-0 top-1/2 z-10 flex h-10 w-10 -translate-y-1/2 items-center justify-center rounded-full bg-white/90 text-2xl text-dark shadow hover:bg-primary" aria-label="Imagen siguiente"><i class="bx bx-chevron-right"></i></button>
                                    </div>

                                    <!-- Miniaturas -->
                                    <div class="swiper productoMiniaturas mt-4">
                                        <div class="swiper-wrapper">
                                            @foreach ($imagenesCarrusel as $indice => $urlImagen)
                                                <div class="swiper-slide cursor-pointer rounded-lg border-2 border-transparent bg-white p-1 opacity-60 transition">
                                                    <img src="{{ $urlImagen }}" alt="" class="h-16 w-full object-contain" loading="lazy">
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @elseif ($imagenesCarrusel->count() === 1)
                                <img src="{{ $imagenesCarrusel->first() }}" alt="{{ $producto->nombre }}" class="producto-imagen max-h-[520px] w-full object-contain" data-portada="{{ $imagenesCarrusel->first() }}">
                            @else
                                <img src="{{ asset('storage/logo/logo_distrimorgan.png') }}" alt="{{ $producto->nombre }}" class="producto-imagen max-h-72 w-full object-contain" data-portada="{{ asset('storage/logo/logo_distrimorgan.png') }}">
                            @endif
                        </div>

                        <div class="flex flex-col justify-center p-8 sm:p-12 lg:p-16">
                            <p class="mb-3 text-sm font-bold uppercase tracking-[0.18em] text-primary">
                                {{ $producto->categoria?->nombre ?? 'Producto' }}
                            </p>
                            <h1 class="text-3xl font-black uppercase leading-tight text-dark sm:text-5xl">{{ $producto->nombre }}</h1>

                            @if ($producto->marca)
                                <p class="mt-4 text-sm font-semibold uppercase text-gray-500">Marca: {{ $producto->marca->nombre }}</p>
                            @endif

                            <div class="my-8 border-y border-gray-200 py-7 text-gray-700">
                                <p class="whitespace-pre-line leading-relaxed">{{ $producto->descripcion }}</p>
                            </div>

                            @if ($coloresDisponibles->count())
                                <div class="mb-7">
                                    <p class="mb-3 font-bold text-dark">Selecciona un color</p>
                                    <div class="flex flex-wrap gap-3">
                                        @foreach ($producto->productoColores as $productoColor)
                                            @if (!$productoColor->color?->es_predeterminado && (is_null($productoColor->stock) || $productoColor->stock > 0))
                                                <button type="button" class="producto-color h-8 w-8 rounded-full border-2 border-gray-300 transition hover:scale-110" data-color-id="{{ $productoColor->color->id }}" data-color-name="{{ $productoColor->color->nombre }}" data-color-hex="{{ $productoColor->color->codigo_hex }}" data-producto-color-id="{{ $productoColor->id }}" data-stock="{{ $productoColor->stock ?? '' }}" data-imagen="{{ $productoColor->imagenes->first() ? asset('storage/' . $productoColor->imagenes->first()->imagen) : '' }}" style="background-color: {{ $productoColor->color->codigo_hex }}" title="{{ $productoColor->color->nombre }}"></button>
                                            @endif
                                        @endforeach
                                    </div>
                                    <p class="mt-2 text-sm text-gray-500">Color: <span class="color-seleccionado">Selecciona una opción</span></p>
                                </div>
                            @endif

                            <p class="mb-5 text-sm font-semibold text-gray-600" data-stock-label>
                                @if ($productoSinColor)
                                    {{ $stockProducto !== null ? 'Stock: ' . $stockProducto : 'Disponible' }}
                                @else
                                    Selecciona un color para continuar
                                @endif
                            </p>

                            <div class="flex flex-wrap items-center gap-4">
                                <div class="flex overflow-hidden rounded-lg border">
                                    <button type="button" class="btn-cantidad-menos h-11 w-11 bg-gray-100 hover:bg-primary">-</button>
                                    <div class="cantidad-producto flex h-11 w-12 items-center justify-center font-bold">1</div>
                                    <button type="button" class="btn-cantidad-mas h-11 w-11 bg-gray-100 hover:bg-primary">+</button>
                                </div>
                                <button type="button" class="btn-agregar-carrito rounded-lg bg-primary px-6 py-3 font-bold text-dark transition hover:bg-dark hover:text-white" data-producto-id="{{ $producto->id }}" data-producto-nombre="{{ $producto->nombre }}" data-tiene-colores="{{ $coloresDisponibles->count() ? '1' : '0' }}" data-stock="{{ $stockProducto ?? '' }}">
                                    Agregar al carrito
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            </div>
        </main>

        @include('partials.footer')

        <style>
            .productoMiniaturas .swiper-slide-thumb-active { opacity: 1; border-color: #C9A03A; }
        </style>
        <script>
            (() => {
                const carrusel = document.querySelector('.productoCarrusel');

                if (!carrusel || typeof Swiper === 'undefined') return;

                const miniaturas = new Swiper('.productoMiniaturas', {
                    slidesPerView: 4,
                    spaceBetween: 8,
                    watchSlidesProgress: true,
                    breakpoints: { 640: { slidesPerView: 5 } },
                });

                new Swiper(carrusel, {
                    spaceBetween: 16,
                    navigation: {
                        nextEl: carrusel.querySelector('.carrusel-siguiente'),
                        prevEl: carrusel.querySelector('.carrusel-anterior'),
                    },
                    thumbs: { swiper: miniaturas },
                });
            })();
        </script>
    </body>
</html>
