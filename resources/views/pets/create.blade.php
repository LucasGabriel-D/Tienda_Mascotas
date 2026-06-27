@extends('layouts.app')

@section('title', 'Registrar Mascota')

@section('content')
<div class="card">
    <h2><i class="fa-solid fa-file-circle-plus"></i> Registrar Nueva Mascota</h2>
    
    <form action="{{ route('pets.store') }}" method="POST">
        @csrf
        
        <div class="form-group">
            <label><i class="fa-solid fa-tag"></i> Nombre:</label>
            <input type="text" name="name" placeholder="Ej. Firulais" required>
        </div>
        
        <div class="form-group">
            <label><i class="fa-solid fa-paw"></i> Especie:</label>
            <input type="text" name="species" placeholder="Ej. Perro, Gato, Loro" required>
        </div>
        
        <div class="form-group">
            <label><i class="fa-solid fa-clock"></i> Edad (años):</label>
            <input type="number" name="age" placeholder="Ej. 3" required>
        </div>
        
        <button type="submit" class="btn">
            <i class="fa-solid fa-floppy-disk"></i> Guardar Mascota
        </button>
        
        <a href="{{ route('pets.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i> Volver al listado
        </a>
    </form>
</div>
@endsection