@extends('layout')

@section('content')
    <header>
        <h1>Posts</h1>
        <a href="{{ route('posts.create') }}" class="btn btn-primary">Create New Post</a>
    </header>

    @if($posts->isEmpty())
        <div class="card">
            <div class="card-body">
                <p class="card-text">No posts available yet. Why not create one?</p>
            </div>
        </div>
    @else
        @foreach($posts as $post)
            <div class="card">
                <div class="card-body">
                    <h2 class="card-title">{{ $post->title }}</h2>
                    <p class="card-text">{{ Str::limit($post->content, 150) }}</p>
                    <div class="actions">
                        <a href="{{ route('posts.show', $post->id) }}" class="btn btn-secondary">View</a>
                        <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-secondary">Edit</a>
                        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
@endsection
