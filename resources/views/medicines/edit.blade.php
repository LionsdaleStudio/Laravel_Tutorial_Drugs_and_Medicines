@extends('layouts.app')

@section('content')
    <h3>Edit the details of {{ $medicine->name }}</h5>
        @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        <hr>

        <div class="form-container">
            <form action="{{ route('medicines.update', $medicine) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="input-container">
                    <label for="name">Name</label>
                    <input type="text" name="name" id="name" value="{{ old('name', $medicine->name) }}">
                </div>
                <div class="input-container">
                    <label for="year">Year of Invention</label>
                    <input type="number" name="year" id="year" step="1" min="0"
                        value="{{ old('year', $medicine->year) }}">
                </div>
                <div class="input-container-checkbox">
                    <label for="prescription">Prescription needed?</label>
                    <input type="checkbox" name="prescription" id="prescription" value="1" {{ $medicine->prescription ? "checked" : "" }}>
                </div>
                <div class="input-container">
                    <label for="effect">Effect</label>
                    <input type="text" name="effect" id="effect" value="{{ old('effect', $medicine->effect) }}">
                </div>
                <div class="button-container">
                    <button type="submit">Update {{$medicine->name}}</button>
                </div>
            </form>
        </div>
    @endsection
