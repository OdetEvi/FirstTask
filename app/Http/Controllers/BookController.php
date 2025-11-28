<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreBookRequest;
use App\Http\Requests\UpdateBookRequest;
use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Using Eloquent ORM to retrieve all books, ordered by title
        $books = Book::orderBy('title', 'asc')->get();
        
        return view('books.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('books.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBookRequest $request)
    {
        try {
            $book = Book::create($request->validated());

            return redirect()->route('books.index')
                ->with('success', 'Book created successfully.');
        } catch (\Exception $e) {
            return redirect()->route('books.create')
                ->with('error', 'Failed to create book. Please try again.')
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     * Using route model binding - Laravel automatically resolves the Book model
     */
    public function show(Book $book)
    {
        return view('books.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     * Using route model binding - Laravel automatically resolves the Book model
     */
    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    /**
     * Update the specified resource in storage.
     * Using route model binding and Eloquent's update() method
     */
    public function update(UpdateBookRequest $request, Book $book)
    {
        try {
            // Using Eloquent ORM update() method with mass assignment
            $book->update($request->validated());

            return redirect()->route('books.index')
                ->with('success', 'Book updated successfully.');
        } catch (\Exception $e) {
            return redirect()->route('books.edit', $book)
                ->with('error', 'Failed to update book. Please try again.')
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     * Using route model binding and Eloquent's delete() method
     */
    public function destroy(Book $book)
    {
        try {
            // Using Eloquent ORM delete() method
            $book->delete();

            return redirect()->route('books.index')
                ->with('success', 'Book deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('books.index')
                ->with('error', 'Failed to delete book. Please try again.');
        }
    }
}
