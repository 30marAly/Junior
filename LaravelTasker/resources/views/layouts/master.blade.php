<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Laravel Tasker')</title>
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body class="bg-gray-100 text-gray-900">

    @include('partials.navbar')

    <main class="py-8 container mx-auto">
        @yield('content')
    </main>

</body>
</html>
