@extends('layouts.app')

@section('title', $book->title)

@section('styles')
<style>
    .book-details {
        max-width: 700px;
        margin: 0 auto;
    }
    .book-title {
        font-size: 28px;
        font-weight: bold;
        color: #333;
        margin-bottom: 10px;
    }
    .book-author {
        font-size: 18px;
        color: #666;
        margin-bottom: 30px;
    }
    .detail-item {
        margin-bottom: 20px;
        padding-bottom: 20px;
        border-bottom: 1px solid #eee;
    }
    .detail-item:last-child {
        border-bottom: none;
    }
    .detail-label {
        font-weight: bold;
        color: #333;
        margin-bottom: 5px;
    }
    .detail-value {
        color: #666;
        font-size: 16px;
    }
    .detail-value.empty {
        color: #999;
        font-style: italic;
    }
    .actions {
        text-align: center;
        margin-top: 30px;
    }
</style>
@endsection

@section('content')
    <h1>Book Details</h1>
    
    <div class="card book-details">
        <div class="book-title">{{ $book->title }}</div>
        <div class="book-author">{{ $book->author }}</div>
        
        <div class="detail-item">
            <div class="detail-label">ISBN</div>
            <div class="detail-value {{ !$book->isbn ? 'empty' : '' }}">
                {{ $book->isbn ?? 'Not provided' }}
            </div>
        </div>
        
        <div class="detail-item">
            <div class="detail-label">Published Date</div>
            <div class="detail-value {{ !$book->published_at ? 'empty' : '' }}">
                {{ $book->published_at ? $book->published_at->format('F j, Y') : 'Not provided' }}
            </div>
        </div>
        
        @if($book->description)
            <div class="detail-item">
                <div class="detail-label">Description</div>
                <div class="detail-value">{{ $book->description }}</div>
            </div>
        @endif
        
        <div class="actions">
            <a href="{{ route('books.edit', $book->id) }}" class="btn btn-primary">Edit Book</a>
            <a href="{{ route('books.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
@endsection
