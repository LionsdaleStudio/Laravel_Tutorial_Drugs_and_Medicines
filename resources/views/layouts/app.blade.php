<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Medicines and Drugs</title>
    {{-- A {} zárójelek PHP kódot illesztenek a html kódba --}}
    {{-- asset() funkció a public mappában keres dolgokat --}}
    <link rel="stylesheet" href="{{ asset("css/style.css") }}">
</head>
<body>
    <h1>Welcome to our M&D page!</h1>
    <hr>
    <a href="{{route('medicines.index')}}">List all Medicines</a>
    <a href="{{route('drugs.index')}}">List all Drugs</a>
    <a href="{{route('inventors.index')}}">List all Inventors</a>

    <div class="container">
        @yield("content")
    </div>
</body>
</html>