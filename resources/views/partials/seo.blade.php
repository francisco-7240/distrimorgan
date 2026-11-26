{{--
    Etiquetas SEO de cada página pública.

    @include('partials.seo', [
        'titulo' => 'Título de la página',            // sin el nombre del sitio
        'descripcion' => 'Descripción de 120-160 caracteres',
        'imagen' => 'https://...',                    // opcional: imagen para compartir
        'tipo' => 'website',                          // opcional: website | product
        'canonical' => 'https://...',                 // opcional: por defecto la URL sin parámetros
        'indexar' => true,                            // opcional: false para noindex
        'jsonLd' => [ ...datos estructurados extra... ],
    ])
--}}
@php
    $sitio = config('app.name');
    $tituloCompleto = isset($titulo) && $titulo !== '' ? $titulo . ' | ' . $sitio : $sitio;
    $descripcion = \Illuminate\Support\Str::limit(trim(preg_replace('/\s+/', ' ', strip_tags($descripcion ?? ''))), 160, '…');
    $canonical = $canonical ?? url()->current();
    $imagen = $imagen ?? asset('storage/img/img-banner-principal.jpg');
    $tipo = $tipo ?? 'website';
    $indexar = $indexar ?? true;

    $redes = array_values(array_filter([
        config('app.redfacebook'),
        config('app.redinstagram'),
        config('app.redyoutube'),
        config('app.redtiktok'),
    ]));

    // Datos del negocio: le indican a Google que es una tienda física en Neiva.
    $negocio = [
        '@context' => 'https://schema.org',
        '@type' => 'Store',
        '@id' => url('/') . '#negocio',
        'name' => 'Distri Morgan',
        'alternateName' => 'Distribuidora Morgan',
        'url' => url('/'),
        'logo' => asset('storage/logo/logo_distrimorgan.png'),
        'image' => asset('storage/img/img-banner-principal.jpg'),
        'description' => 'Distribuidora de equipos industriales y profesionales, básculas, repuestos y servicio técnico en Neiva, Huila.',
        'telephone' => '+57 302 6400248',
        'email' => 'ventas@distrimorgan.com',
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'Neiva',
            'addressRegion' => 'Huila',
            'addressCountry' => 'CO',
        ],
        'areaServed' => 'CO',
        'openingHoursSpecification' => [
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'],
                'opens' => '07:00',
                'closes' => '17:30',
            ],
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => 'Saturday',
                'opens' => '08:00',
                'closes' => '12:00',
            ],
        ],
        'sameAs' => $redes,
    ];

    $bloquesJsonLd = array_merge([$negocio], $jsonLd ?? []);
    $opcionesJson = JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP;
@endphp
<title>{{ $tituloCompleto }}</title>
<meta name="description" content="{{ $descripcion }}">
<meta name="robots" content="{{ $indexar ? 'index, follow, max-image-preview:large' : 'noindex, follow' }}">
<link rel="canonical" href="{{ $canonical }}">

<!-- Vista previa al compartir (WhatsApp, Facebook, LinkedIn, X) -->
<meta property="og:locale" content="es_CO">
<meta property="og:type" content="{{ $tipo === 'product' ? 'product' : 'website' }}">
<meta property="og:site_name" content="{{ $sitio }}">
<meta property="og:title" content="{{ $tituloCompleto }}">
<meta property="og:description" content="{{ $descripcion }}">
<meta property="og:url" content="{{ $canonical }}">
<meta property="og:image" content="{{ $imagen }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $tituloCompleto }}">
<meta name="twitter:description" content="{{ $descripcion }}">
<meta name="twitter:image" content="{{ $imagen }}">

@foreach ($bloquesJsonLd as $bloque)
<script type="application/ld+json">{!! json_encode($bloque, $opcionesJson) !!}</script>
@endforeach
