@extends('layouts.app')

@section('content')
    <h3>List all the users of {{ $medicine?->name }}</h3>
    <hr>
    @if (count($medicine_users) == 0)
        <p>Ezt a gyógyszert nem használja még senki.</p>
    @else
        <ul>
            @foreach ($medicine_users as $m_user)
                <li>{{ $m_user?->name }}</li>
            @endforeach
        </ul>
    @endif

@endsection
