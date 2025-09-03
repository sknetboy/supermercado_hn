<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Supermercado</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
</head>

<body class="container">
    <nav>
        <ul>
            <li><a href="{{ route('products.index') }}">Productos</a></li>
            <li><a href="{{ route('cart.index') }}">Carrito</a></li>
        </ul>
    </nav>
    <main>@yield('content')</main>
</body>

</html>