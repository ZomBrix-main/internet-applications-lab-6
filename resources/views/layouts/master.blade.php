<!doctype html>
<html lang="pl">
<head>
  <meta charset="utf-8">
  <title>Aplikacja</title>

  @include('partials.styles')
</head>
<body>
    
@include('partials.header')

<main class="container mt-5">
    @yield('content')
</main>

@include('partials.footer')

@include('partials.scripts')
      
</body>
</html>