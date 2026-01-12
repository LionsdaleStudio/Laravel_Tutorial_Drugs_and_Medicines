@extends("layouts.app")

@section("content")
    <h3>Here are the details of {{ $medicine->name }}</h5>
    <hr>

    <div class="form-container">
        <img src="{{ asset("storage/images/placeholder.png") }}" alt="Placeholder">
        <table>
            <tbody>
                <tr>
                    <td>Name</td>
                    <td>{{ $medicine->name }}</td>
                </tr>
                <tr>
                    <td>Presrciption needed?</td>
                    <td>{{ $medicine->prescription ? "Yes" : "No" }}</td>
                </tr>
                <tr>
                    <td>Year of Discovery</td>
                    <td>{{ $medicine->year }}</td>
                </tr>
                <tr>
                    <td>Effect</td>
                    <td>{{ $medicine->effect }}</td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection