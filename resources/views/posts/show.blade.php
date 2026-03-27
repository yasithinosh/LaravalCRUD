@extends('layout')

@section('content')
    <header>
        <h1>{{ $post->title }}</h1>
        <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back to List</a>
    </header>

    <div class="card">
        <div class="card-body">
            <p class="card-text" style="white-space: pre-wrap;">{{ $post->content }}</p>
            <div class="actions">
                <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-secondary">Edit</a>
                <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </div>
        </div>
    </div>
@endsection
