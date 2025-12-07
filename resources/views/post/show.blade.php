@extends('layouts.layout')

@push('styles')
    @vite(['resources/css/layoutcss.css'])
@endpush

@section('content')
<div class="container">

    <a href="{{ route('posts.index') }}" class="secondary">Volver</a>

    <h1>{{ $post->title }}</h1>
    <p>{{ $post->content }}</p>
    <p>Por {{ $post->user->name ?? 'Desconocido' }}</p>
    <p>{{ $post->created_at->format('d M, Y') }}</p>

    @auth
        <a href="{{ route('posts.edit', $post->id) }}">Editar</a>
        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Eliminar</button>
        </form>
    @endauth

    <hr>

    <h3>Comentarios</h3>
    @foreach($post->comments as $comment)
        <p><strong>{{ $comment->user->name ?? $comment->name ?? 'Anonimo' }}:</strong> {{ $comment->content }}</p>
    @endforeach

    <form action="{{ route('comments.store') }}" method="POST">
        @csrf
        <input type="hidden" name="post_id" value="{{ $post->id }}">
        <textarea name="content" placeholder="Escribe tu comentario"></textarea>

        @guest
            <input type="text" name="name" placeholder="Tu nombre">
            <input type="email" name="email" placeholder="Tu correo (opcional)">
        @endguest

        <button type="submit">Enviar comentario</button>
    </form>
</div>
@endsection
