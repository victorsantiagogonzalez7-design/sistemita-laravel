@extends('layout')

@section('content')
    <h1>Editar Estudiante</h1>

    <form action="{{ route('students.update', $student['id']) }}" method="POST">
        @csrf
        @method('PUT') 
        
        <label>Nombre:</label>
        <input type="text" name="name" value="{{ $student['name'] }}" required>

        <label>Email:</label>
        <input type="email" name="email" value="{{ $student['email'] }}" required>

        <label>Teléfono:</label>
        <input type="text" name="phone" value="{{ $student['phone'] }}" required>
        
        <label>Lenguaje:</label>
        <input type="text" name="language" value="{{ $student['language'] }}" required>

        <button type="submit">Actualizar</button>
    </form>
@endsection