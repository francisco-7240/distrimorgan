@foreach ($productos as $producto)
    @php
        $imagenPortada = $producto->imagenes->where('es_portada', true)->first();
        $imagenOriginal = $imagenPortada ? asset('storage/' . $imagenPortada->imagen) : asset('storage/logo/logo_distrimorgan.png');
        $miniatura = \App\Support\Miniatura::url($imagenPortada?->imagen);
        $coloresDisponibles = $producto->productoColores->filter(fn ($productoColor) => !$productoColor->color->es_predeterminado && (is_null($productoColor->stock) || $productoColor->stock > 0));
        $productoSinColor = $coloresDisponibles->isEmpty();
        $stockProducto = $productoSinColor ? $producto->productoColores->first()?->stock : null;
    @endphp

    <div class="producto-card flex h-full flex-col bg-gray-200 p-2 rounded-2xl shadow-sm hover:shadow-xl transition border border-gray-200" data-producto-card data-producto-id="{{ $producto->id }}" data-categoria-id="{{ $producto->categoria_id }}" data-producto-nombre="{{ strtolower($producto->nombre) }}" data-producto-slug="{{ $producto->slug }}" data-marca-id="{{ $producto->marca_id }}" data-producto-fecha="{{ $producto->created_at->timestamp }}">
        <!-- Imagen -->
        <a href="{{ route('producto.detalle', ['producto' => $producto, 'slug' => $producto->slug]) }}" class="flex justify-center relative w-full h-56 overflow-hidden rounded-2xl bg-gray-50 mb-1">
            <img src="{{ $miniatura ?? $imagenOriginal }}" class="producto-imagen h-56 object-contain" alt="{{ $producto->nombre }}" loading="lazy" decoding="async" onerror="if (!this.dataset.fallo) { this.dataset.fallo = 1; this.src = this.dataset.original; }" data-original="{{ $imagenOriginal }}" data-portada="{{ $miniatura ?? $imagenOriginal }}" data-portada-original="{{ $imagenOriginal }}">
        </a>

        <!-- Marca y colores -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 mt-4">
            <!-- Marca -->
            @if ($producto->marca)
                <span class="text-xs uppercase text-gray-500 font-semibold">
                    {{ $producto->marca->nombre }}
                </span>
            @endif
            <!-- Colores -->
            @if ($coloresDisponibles->count())
                <div class="flex flex-col items-start gap-1">
                    <!-- Color seleccionado -->
                    <p class="text-xs font-semibold">
                        Color: <span class="text-xs text-gray-500 color-seleccionado"></span>
                    </p>
                    <div class="flex gap-2">
                        @foreach ($producto->productoColores as $productoColor) 
                        @if (is_null($productoColor->stock) || $productoColor->stock > 0)
                            <button type="button" class="producto-color w-5 h-5 rounded-full border-2 border-gray-300 cursor-pointer transition hover:scale-110" data-color-id="{{ $productoColor->color->id }}" data-color-name="{{ $productoColor->color->nombre }}" data-color-hex="{{ $productoColor->color->codigo_hex }}" data-producto-color-id="{{ $productoColor->id }}" data-stock="{{ $productoColor->stock ?? '' }}" data-imagen="{{ \App\Support\Miniatura::url($productoColor->imagenes->first()?->imagen) }}" data-imagen-original="{{ $productoColor->imagenes->first() ? asset('storage/' . $productoColor->imagenes->first()->imagen) : '' }}" style="background-color: {{ $productoColor->color->codigo_hex }}" title="{{ $productoColor->color->nombre }} - Stock: {{ $productoColor->stock ?? 'Disponible' }}"></button>
                        @endif
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <!-- Nombre -->
        <h3 class="mt-1 font-black uppercase text-black text-lg">
            <a href="{{ route('producto.detalle', ['producto' => $producto, 'slug' => $producto->slug]) }}" class="block truncate transition hover:text-primary">
                {{ $producto->nombre }}
            </a>
        </h3>

        <p class="stock-producto mt-2 text-sm font-semibold text-gray-600" data-stock-label>
            @if ($productoSinColor)
                Stock: {{ $stockProducto ?? 'Disponible' }}
            @else
                Stock: Seleccione un color
            @endif
        </p>

        <!-- Cantidad y agregar -->
        <div class="flex items-end justify-between mt-auto pt-4 gap-2">
            <!-- Cantidad -->
            <div class="flex border rounded-lg overflow-hidden">
                <button type="button" class="btn-cantidad-menos w-10 h-10 bg-gray-100 hover:bg-primary hover:text-white transition">-</button>
                <div class="cantidad-producto w-12 flex items-center justify-center font-bold" >1</div>
                <button type="button" class="btn-cantidad-mas w-10 h-10 bg-gray-100 hover:bg-primary hover:text-white transition">+</button>
            </div>
            <!-- Agregar -->
            <button type="button" class="btn-agregar-carrito bg-primary hover:bg-dark hover:text-white text-black font-bold rounded-lg px-5 py-3 transition" data-producto-id="{{ $producto->id }}" data-producto-nombre="{{ $producto->nombre }}" data-tiene-colores="{{ $coloresDisponibles->count() ? '1' : '0' }}" data-stock="{{ $stockProducto ?? '' }}">
                Agregar
            </button>
        </div>

    </div>
@endforeach