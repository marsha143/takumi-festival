<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title')</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet">

</head>


<body class="bg-[#f6faff] font-[Inter]">

    @include('participant.partials.sidebar')

    @include('participant.partials.header')

   <main id="mainContent" class="ml-[280px] mt-16 transition-all duration-300">
        <div class="p-8">
            @yield('content')
        </div>
    </main>

</body>
<script>

const sidebar=document.getElementById("sidebar");
const toggle=document.getElementById("toggleSidebar");
const main=document.getElementById("mainContent");

toggle.addEventListener("click",()=>{

    sidebar.classList.toggle("w-[280px]");
    sidebar.classList.toggle("w-20");

    main.classList.toggle("ml-[280px]");
    main.classList.toggle("ml-20");

});

</script>
</html>