@extends('layouts.app')

@section('content')
<style>
    /* Contenedor principal para centrar la tarjeta */
    .form-container {
        display: flex;
        justify-content: center;
        padding-top: 20px;
    }

    /* Estilo de la tarjeta (Card) igual a tu imagen */
    .note-card {
        background: white;
        width: 100%;
        max-width: 450px;
        border-radius: 8px;
        border-top: 6px solid #3b82f6; /* El borde azul característico */
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        padding: 25px;
    }

    .note-card h1 {
        font-size: 1.4rem;
        margin-bottom: 20px;
        color: #1a202c;
    }

    .back-link {
        text-decoration: none;
        color: #3b82f6;
        font-size: 0.9rem;
        display: block;
        margin-bottom: 10px;
    }

    /* Estilo de los inputs y etiquetas */
    label {
        display: block;
        font-weight: 600;
        font-size: 0.85rem;
        margin-bottom: 5px;
        color: #4a5568;
    }

    input[type="text"], select {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        background-color: #fcfcfc;
    }

    /* Botón de creación */
    .btn-submit {
        background-color: #3b82f6;
        color: white;
        border: none;
        padding: 12px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: bold;
        width: 100%;
        transition: background 0.2s;
    }

    .btn-submit:hover {
        background-color: #2563eb;
    }
</style>

<div class="form-container">
    <div class="note-card">
        <a href="{{ route('notes.index') }}" class="back-link">← Volver</a>
        <h1>Crear Nueva Nota</h1>

        <form method="POST" action="{{ route('notes.store') }}">
            @csrf
            
            <label>Título</label>
            <input type="text" name="title" placeholder="Título de la nota" required />

            <label>Descripción</label>
            <input type="text" name="descriptio" placeholder="Escribe aquí la descripción..." />

            <label>Estado (Done)</label>
            <select name="done">
                <option value="0">Pendiente</option>
                <option value="1">Completado</option>
            </select>

            <label>Autor</label>
            <input type="text" name="Author" placeholder="Nombre del autor" />

            <input type="submit" value="Crear Nota" class="btn-submit" />
        </form>
    </div>
</div>
@endsection