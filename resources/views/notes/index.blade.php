@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">Notes App</h1>
        
        <div class="d-flex justify-content-end ">
            <a href="{{ route('notes.showNote') }}" class="btn btn-primary mb-3">
                Dashboard
            </a>
        </div>

    <div class="card mb-4">
        <div class="card-body">
            <form method="POST" action="/notes">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Title</label>
                    <input name="title" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Content</label>
                    <textarea name="content" class="form-control" rows="3" required></textarea>
                </div>

                <button class="btn btn-primary">Add Note</button>
            </form>
            
        </div>
        
    </div>
    
    @foreach($notes as $note)
        <div class="card mb-2">
            <div class="card-body">
                <h5 class="card-title">{{ $note->title }}</h5>
                <p class="card-text">{{ $note->content }}</p>

                <form method="POST" action="/notes/{{ $note->id }}">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger">Delete</button>
                </form>
            </div>
        </div>
    @endforeach
</div>
@endsection
