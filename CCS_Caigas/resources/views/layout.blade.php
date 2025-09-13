<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','laravel projects')</title>

    <!-- Bootstrap CSS (CDN) -->
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    @stack('styles')
    

</head>
<body>

    <div class = "container">
    @yield('content')
    </div>
   


    <!-- Bootstrap JS + Popper (CDN) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS (CDN style inline example) -->
    <script>
        document.addEventListener("DOMContentLoaded", () => {
            console.log("Home Page Loaded");
        });
    </script>

    <script src="{{ asset('js/global.js') }}"></script>

    @stack('scripts')
</body>
</html>
