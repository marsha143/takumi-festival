<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Takumi Festival')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Google Material Symbols -->
    <link rel="stylesheet"
          href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" />

    @stack('styles')
</head>

<body class="min-h-screen bg-background">

    @yield('content')

    @stack('scripts')

</body>
</html>
