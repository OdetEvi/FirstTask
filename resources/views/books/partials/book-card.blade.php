<div class="card book-card">
    <div class="book-content">
        <div class="book-title">
            <a href="{{ route('books.show', $book->id) }}">{{ $book->title }}</a>
        </div>
        <div class="book-author">{{ $book->author }}</div>
    </div>
    <div class="book-actions">
        <a href="{{ route('books.edit', $book->id) }}" class="edit">Edit</a>
        <form action="{{ route('books.destroy', $book->id) }}" method="POST" style="margin: 0;">
            @csrf
            @method('DELETE')
            <button type="submit" class="delete" onclick="return confirm('Delete this book?')">Delete</button>
        </form>
    </div>
</div>

