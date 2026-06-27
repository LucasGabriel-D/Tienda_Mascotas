@extends('layouts.app')

@section('title', 'Listado de Mascotas')

@section('content')
<div class="card">
    <h2><i class="fa-solid fa-folder-open"></i> Directorio de Mascotas</h2>
    
    @if(session('success'))
        <div class="alert-success">
            <i class="fa-solid fa-circle-check"></i> {{ session('success') }}
        </div>
    @endif
    
    <div class="actions">
        <a href="{{ route('pets.create') }}" class="btn">
            <i class="fa-solid fa-circle-plus"></i> Registrar Nueva Mascota
        </a>
    </div>
    
    <table class="table">
        <thead>
            <tr>
                <th><i class="fa-solid fa-hashtag"></i> ID</th>
                <th><i class="fa-solid fa-tag"></i> Nombre</th>
                <th><i class="fa-solid fa-paw"></i> Especie</th>
                <th><i class="fa-solid fa-clock"></i> Edad</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pets as $pet)
            <tr>
                <td>{{ $pet->id }}</td>
                <td><strong>{{ $pet->name }}</strong></td>
                <td>{{ $pet->species }}</td>
                <td>{{ $pet->age }} años</td>
            </tr>
            @endforeach
        </tbody>
    </table>
    
    {{ $pets->links() }}
</div>
@endsection