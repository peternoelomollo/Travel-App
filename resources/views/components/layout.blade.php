<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{$heading}}</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css">
<script  src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>
  <link rel="stylesheet" href="/CSS/layout.css">
  <link rel="stylesheet" href="{{url('/CSS/home.css')}}">
  
</head>
<body>
  {{-- <nav>
  <x-nav-link >
    
  </x-nav-link>

  </nav> --}}
    {{-- <hr>
         <h1>this is the{{$heading}}page</h1>
    <hr> --}}


<main class="m-50">


<div>
  {{$slot}}
</div>
<x-footer>
</x-footer>
</main>
</body>
</html>