@extends('layout')

@section('content')
    <h1>Nuevo registro</h1>

    <form action="{{ route('students.store') }}" method="POST">
        @csrf 
        
        <label>Nombre:</label>
        <input type="text" name="name" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Teléfono:</label>
        <input type="text" name="phone" required>
        
        <label>Lenguaje:</label>
        <input type="text" name="language" required>

        <button type="submit">Guardar</button>
    </form>
@endsection