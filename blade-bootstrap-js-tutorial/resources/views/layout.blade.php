<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
 
    <!-- link to css/app.css file -->
    <link rel="stylesheet" href="{{asset('css/app.css')}}">
</head>
<body>


    @include('header')
    
    <div class="container">
        
        @yield('content')
    </div>

    <footer class="text-center mt-4 bg-dark text-light p-4">
        <p>Copyright &copy; 2025 My Laravel app</p>
    </footer>
    
       <!-- link to js/app.js file -->
    <script src="{{asset('js/app.js')}}"></script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>