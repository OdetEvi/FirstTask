<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'isbn', //international standard book number
        'published_at',
        'description',
    ];

   
    protected function casts(): array
    {
        return [
            'published_at' => 'date',
        ];
    }

    /**
     * Query scope to get books by author
     */
    public function scopeByAuthor($query, string $author)
    {
        return $query->where('author', $author);
    }

    /**
     * Query scope to get recently published books
     */
    public function scopeRecent($query, int $years = 5)
    {
        return $query->where('published_at', '>=', now()->subYears($years));
    }

    /**
     * Query scope to search books by title or author
     */
    public function scopeSearch($query, string $search)
    {
        return $query->where('title', 'like', "%{$search}%")
                     ->orWhere('author', 'like', "%{$search}%");
    }
}
