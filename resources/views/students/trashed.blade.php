@extends('layouts.layout')

@section('title', 'Ištrinti studentai')

@section('content')
<div class="container mt-4">
    <div class="card">
        <div class="card-header bg-danger text-white">
            <h2 class="mb-0">Ištrinti studentai</h2>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <table class="table table-striped table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Vardas</th>
                        <th>Pavardė</th>
                        <th>Adresas</th>
                        <th>Telefonas</th>
                        <th>Grupė</th>
                        <th>Gimimo data</th>
                        <th>Veiksmai</th>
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
                            <td>
                                <form action="{{ route('students.restore', $student->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Atkurti</button>
                                </form>

                                <form action="{{ route('students.forceDelete', $student->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Ar tikrai norite visiškai ištrinti?')">Ištrinti visam laikui</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            {{ $students->links() }}

            <a href="{{ route('students.index') }}" class="btn btn-primary mt-3">Grįžti į studentų sąrašą</a>
        </div>
    </div>
</div>
@endsection