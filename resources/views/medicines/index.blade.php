@extends('layouts.app')


@section('content')
    <h3>These are our available medicines:</h3>
    <hr>

    <ul> {{-- Lista --}}
        @foreach ($medicines as $medicine)
            {{-- Mindent ami a gyógyszerkben van megfog gyógyszer néven a ciklus --}}
            <li>{{ $medicine->name }}</li> {{-- Csinál egy list item-et és a nevét kiírja az aktuális gyógyszernek --}}
        @endforeach
    </ul>
@endsection
