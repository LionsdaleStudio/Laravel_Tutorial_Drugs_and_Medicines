@extends('layouts.app')


@section('content')
    <h3>These are our available totally legal i swear drugs:</h3>
    <hr>

    <ul>
        @foreach ($drugs as $drug)
            <li>{{ $drug->name }}</li>
        @endforeach
    </ul>
@endsection
