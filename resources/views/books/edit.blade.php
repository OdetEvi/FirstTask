@extends('layouts.app')

@section('title', 'Edit Book')

@section('content')
    <h1>Edit Book</h1>
    
    <div class="card">
        <form action="{{ route('books.update', $book->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label for="title">Title *</label>
                <input type="text" id="title" name="title" value="{{ old('title', $book->title) }}" 
                       required maxlength="255" minlength="1" 
                       placeholder="Enter book title"
                       class="@error('title') error-field @enderror">
                @error('title')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="author">Author *</label>
                <input type="text" id="author" name="author" value="{{ old('author', $book->author) }}" 
                       required maxlength="255" minlength="1" 
                       placeholder="Enter author name"
                       class="@error('author') error-field @enderror">
                @error('author')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="isbn">ISBN</label>
                <input type="text" id="isbn" name="isbn" value="{{ old('isbn', $book->isbn) }}" 
                       maxlength="255" placeholder="Enter ISBN (optional)"
                       class="@error('isbn') error-field @enderror">
                @error('isbn')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="published_at">Published Date</label>
                <input type="date" id="published_at" name="published_at" 
                       value="{{ old('published_at', $book->published_at ? $book->published_at->format('Y-m-d') : '') }}" 
                       max="{{ date('Y-m-d') }}"
                       class="@error('published_at') error-field @enderror">
                @error('published_at')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-group">
                <label for="description">Description</label>
                <textarea id="description" name="description" 
                          maxlength="1000" placeholder="Enter book description (optional)"
                          class="@error('description') error-field @enderror">{{ old('description', $book->description) }}</textarea>
                @error('description')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>
            
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Update Book</button>
                <a href="{{ route('books.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
@endsection
