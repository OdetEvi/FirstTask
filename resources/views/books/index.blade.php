@extends('layouts.app')

@section('title', 'Books')

@section('styles')
<style>
    .books-list { 
        display: flex; 
        flex-direction: column; 
        gap: 20px; 
        margin-top: 20px; 
    }
    .book-card { 
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }
    .book-content { flex: 1; }
    .book-title { font-size: 20px; font-weight: bold; color: #333; margin-bottom: 5px; }
    .book-title a { color: #333; text-decoration: none; }
    .book-title a:hover { color: #666; text-decoration: underline; }
    .book-author { color: #666; }
    .book-actions { 
        display: flex; 
        flex-direction: column; 
        gap: 8px; 
        margin-left: 20px;
    }
    .book-actions a, .book-actions button { 
        padding: 8px 16px; 
        text-decoration: none; 
        display: block; 
        border-radius: 4px; 
        text-align: center;
        width: 80px;
        border: 1px solid #ccc;
        font-size: 14px;
        cursor: pointer;
        box-sizing: border-box;
        background-color: #f0f0f0; 
        color: #333; 
    }
    .book-actions a:hover, .book-actions button:hover { 
        background-color: #e0e0e0; 
    }
    .book-actions form {
        margin: 0;
        display: block;
    }
    .add { 
        background-color: #879099; 
        color: white; 
        margin-bottom: 20px; 
        padding: 12px 24px; 
        border-radius: 6px;
        border: 1px solid #434647;
        text-decoration: none;
        display: inline-block;
        font-weight: bold;
        transition: background-color 0.3s;
    }
    .add:hover { 
        background-color: #5c6975; 
    }
</style>
@endsection

@section('content')
    <h1>Books</h1>
    
    <div style="text-align: center; margin-bottom: 20px;">
        <a href="{{ route('books.create') }}" class="add">Add New Book</a>
    </div>
    
    @if($books->count() > 0)
        <div class="books-list">
            @foreach($books as $book)
                @include('books.partials.book-card', ['book' => $book])
            @endforeach
        </div>
    @else
        <div class="card" style="text-align: center;">
            <p>No books found. <a href="{{ route('books.create') }}">Add your first book</a></p>
        </div>
    @endif
@endsection
