@extends('layouts.layout')

@section('title', 'Redaguoti studentą')

@section('content')
<div class="container mt-4">
    <h2>Redaguoti studento duomenis</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('students.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Vardas</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $student->name) }}" required>
        </div>

        <div class="mb-3">
            <label for="surname" class="form-label">Pavardė</label>
            <input type="text" name="surname" id="surname" class="form-control" value="{{ old('surname', $student->surname) }}" required>
        </div>

        <div class="mb-3">
            <label for="address" class="form-label">Adresas</label>
            <input type="text" name="address" id="address" class="form-control" value="{{ old('address', $student->address) }}">
        </div>

        <div class="mb-3">
            <label for="phone" class="form-label">Telefonas</label>
            <input type="text" name="phone" id="phone" class="form-control" value="{{ old('phone', $student->phone) }}">
        </div>

        <div class="mb-3">
            <label for="grupe_id" class="form-label">Grupė</label>
            <select name="grupe_id" id="grupe_id" class="form-control" required>
                <option value="">-- Pasirinkite grupę --</option>
                @foreach ($grupes as $grupe)
                    <option value="{{ $grupe->id }}" {{ old('grupe_id', $student->grupe_id) == $grupe->id ? 'selected' : '' }}>
                        {{ $grupe->kodas }} - {{ $grupe->pavadinimas }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="gim_data" class="form-label">Gimimo data</label>
            <input type="date" name="gim_data" id="gim_data" class="form-control" value="{{ old('gim_data', $student->gim_data) }}">
        </div>

        <button type="submit" class="btn btn-primary">Atnaujinti</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Atšaukti</a>
    </form>
</div>
@endsection