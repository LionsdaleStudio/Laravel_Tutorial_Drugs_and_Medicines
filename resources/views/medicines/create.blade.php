@extends("layouts.app")

@section("content")
    <h3>Add new medicine to the database</h5>
        @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
    <hr>

    <div class="form-container">
        <form action="{{ route("medicines.store") }}" method="POST">
            @csrf
            <div class="input-container">
                <label for="name">Name</label>
                <input type="text" name="name" id="name" value="{{ old("name") }}">
            </div>
            <div class="input-container">
                <label for="year">Year of Invention</label>
                <input type="number" name="year" id="year" step="1" min="0" value="{{ old("year") }}">
            </div>
             <div class="input-container-checkbox">
                <label for="prescription">Prescription needed?</label>
                <input type="checkbox" name="prescription" id="prescription" value="1">
            </div>
             <div class="input-container">
                <label for="effect">Effect</label>
                <input type="text" name="effect" id="effect" value="{{old("effect")}}">
            </div>
            <div class="button-container">
                <button type="submit">Add new medicine</button>
            </div>
        </form>
    </div>
@endsection