@extends('layouts.app')

@section('content')
<a href="{{ route('notes.create') }}">Create new nota</a>
<h1 style="text-align: center;">Lista de Notas</h1>

    <div class="notes-container">
        @foreach($notes as $note)
            <div class="note-card">
                <h3>{{ $note->title }}</h3>
                <p>{{ $note->description }}</p>
                <span class="status">Estado: {{ $note->done ? 'Completado' : 'Pendiente' }}</span><br>
                <a href="#">EDIT</a> ||
                <a href="#">ELMINAR</a>
                <span class="author">Por: {{ $note->author }}</span>
            </div>
        @endforeach
    </div>

@endsection
