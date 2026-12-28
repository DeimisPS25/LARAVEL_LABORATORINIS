@extends('layouts.layout')

@section('title', 'Studentų sąrašas')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2>Studentų sąrašas</h2>
        @auth
            <div>
                <a href="{{ route('students.create') }}" class="btn btn-success">Pridėti studentą</a>
                <a href="{{ route('students.trashed') }}" class="btn btn-secondary">Rodyti pašalintus</a>
            </div>
        @endauth
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Vardas</th>
                <th>Pavardė</th>
                <th>Adresas</th>
                <th>Telefonas</th>
                <th>Grupė</th>
                <th>Gimimo data</th>
                @auth
                    <th>Veiksmai</th>
                @endauth
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
                <tr>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->surname }}</td>
                    <td>{{ $student->address }}</td>
                    <td>{{ $student->phone }}</td>
                    <td>{{ $student->grupe ? $student->grupe->kodas . ' - ' . $student->grupe->pavadinimas : 'Nenurodyta' }}</td>
                    <td>{{ $student->gim_data }}</td>
                    @auth
                        <td>
                            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-primary btn-sm">Redaguoti</a>
                            <form action="{{ route('students.destroy', $student->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">Ištrinti</button>
                            </form>
                        </td>
                    @endauth
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $students->links() }}
</div>
@endsection