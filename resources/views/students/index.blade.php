@extends('layout')

@section('content')
<style>
    .btn-link {
        background: none;
        border: none;
        color: red;       
        padding: 0;
        cursor: pointer; 
        font-family: inherit;
    }
</style>
    <h1>Lista</h1>

    <table>
        <thead>
    <tr>
        <th>Nombre</th>
        <th>Email</th>
        <th>Teléfono</th> 
        <th>Lenguaje</th> 
        <th>Acciones</th>
    </tr>
</thead>
<tbody>
    @foreach ($students as $student)
        <tr>
            <td>{{ $student['name'] }}</td>
            <td>{{ $student['email'] }}</td>            
            <td>{{ $student['phone'] }}</td> 
            <td>{{ $student['language'] }}</td>
                    <td>
                        <a href="{{ route('students.edit', $student['id']) }}">✏️ Editar</a>
                        
                        <form action="{{ route('students.destroy', $student['id']) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-link" onclick="return confirm('¿Seguro que quieres borrarlo?')">
                                🗑️ Borrar
                            </button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection