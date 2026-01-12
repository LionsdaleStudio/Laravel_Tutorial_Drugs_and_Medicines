@extends('layouts.app')


@section('content')
    <h3>These are our available medicines:</h3>
    <hr>

    <a href="{{ route("medicines.create") }}">Create a new medicine</a>

    <hr>

    <table>
        <thead>
            <th>Name</th>
            <th>Year of Discovery</th>
            <th>Prescription needed</th>
            <th>Effect</th>
            <th>Inventor</th>
            <th>Actions</th>
        </thead>
        <tbody>
            @foreach ($medicines as $medicine)
                <tr>
                    <td>{{ $medicine->name }}</td>
                    <td>{{$medicine->year}}</td>
                    <td><input type="checkbox" {{$medicine->prescription ? "checked" : ""}} disabled></td>
                    <td>{{$medicine->effect}}</td>
                    <td>{{$medicine->inventor_id}}</td>
                    <td>
                        <form action="" class="actionForm"><button>Show</button></form>
                        <form action="" class="actionForm"><button>Edit</button></form>
                        <form action="" class="actionForm"><button>Delete</button></form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
