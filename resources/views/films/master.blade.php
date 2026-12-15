<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ?? 'Gestor de películas' }}</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
</head>

<body class="bg-light">

    <header class="position-relative text-white text-center shadow-sm overflow-hidden">
        <img src="{{ asset('img/image.jpg') }}" class="position-absolute w-100 h-100"
            style="top: 0; left: 0; object-fit: cover; object-position: center;"
            alt="Cabecera de la página">
        <div class="position-absolute w-100 h-100"
            style="top: 0; left: 0; background: rgba(0, 0, 0, .55);"></div>
        <div class="position-relative container d-flex align-items-center justify-content-center"
            style="min-height: 200px;">
            <h1 class="display-4 font-weight-bold">{{ $title ?? 'Gestor de películas' }}</h1>
        </div>
    </header>

    <main class="container py-4">
        @yield('content')
    </main>

    <footer class="position-relative text-white text-center overflow-hidden">
        <img src="{{ asset('img/image.jpg') }}" class="position-absolute w-100 h-100"
            style="top: 0; left: 0; object-fit: cover; object-position: center;"
            alt="Pie de página">
        <div class="position-absolute w-100 h-100"
            style="top: 0; left: 0; background: rgba(0, 0, 0, .65);"></div>
        <div class="position-relative container d-flex align-items-center justify-content-center"
            style="min-height: 200px;">
            <h2 class="h4 mb-0">{{ $title2 ?? 'Gestor de películas' }}</h2>
        </div>
    </footer>

</body>

</html>