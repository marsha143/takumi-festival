<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>@yield('title', 'Admin')</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

</head>

<body class="m-0 p-0 bg-[#f6faff] font-[Inter] overflow-x-hidden">

    @include('admin.partials.sidebar')

    @include('admin.partials.header')

<main
    id="mainContent"
    class="ml-[280px] pt-16 transition-all duration-300">

    <div class="p-8">

        @yield('content')

    </div>

</main>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script src="{{ asset('js/admin.js') }}"></script>

@yield('scripts')

</body>

</html>