@extends('layouts.app')

@section('content')

    <p>{{ $inventors[0]->name}} a következő város által lett delegálva: {{ $inventors[0]?->city?->name }} </p>
    <hr>
    <p>One to Many kapcsolatként definiált (hasMany) kapcsolat szerinti, összes gyógyszer lekérdezése</p>
    {{-- A php direktíva az oldschool php tag megfelelője blade template engine esetében < ? php ? > --}}
    <table>
        <thead>
            <th>Inventor</th>
            <th>Medicines</th>
        </thead>
        <tbody>
            @foreach ($inventors as $inventor)                {{-- Listázza a feltalálókat  --}}
                <tr>
                    <td>{{ $inventor->name }}</td>
                </tr>
                @if (count($inventor->medicines) == 0) {{-- Ha nem talált fel semmit --}}
                    <tr>
                        <td></td>
                        <td>Nem talált még fel semmit.</td>
                    </tr>
                @endif
                @foreach ($inventor->medicines as $medicine) {{-- Ha van feltalált dolog listázza --}}
                    <tr>
                        <td></td>
                        <td>{{ $medicine->name }}</td>
                    </tr>
                @endforeach
            @endforeach
        </tbody>
    </table>
@endsection
