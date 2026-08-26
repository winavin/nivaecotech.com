<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>
    {{ filled($title ?? null) ? $title.' - '.config('app.name', 'Niva Ecotech') : config('app.name', 'Niva Ecotech') }}
</title>
<meta name="description" content="Niva Ecotech - Empowering Your Future with Sustainable Excellence">

<!-- Fonts -->
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;600;700&family=Inter:wght@300;400;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

<x-favicon />
<meta name="theme-color" content="#16a34a">

@vite(['resources/css/app.css', 'resources/js/app.js'])
