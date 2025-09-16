<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>jobs</title>
</head>
<body>
  
  <x-layout>
  <x-slot:heading>
     jobs
  </x-slot:heading>
    <h2>Jobs Page</h2>

    <ul>
    @foreach($jobs as $job)
<li> 
<a href='/jobs/'>{{$jobs['title']}}: Pays {{$jobs['salary']}}
</a>
  </li>
@endforeach
</ul>
  </x-layout>
</body>
</html>