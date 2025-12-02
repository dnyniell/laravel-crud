<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Access Model to allow which data and table can be access
        $book = Book::all();
        // Return view page
            // Compact transform data into string array
        return view('book.index', compact('book'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Semak data dari form (mesti isi title, author, dan year)
        $validated = $request->validate([
            'title' => 'required|min:3',
            'author' => 'required|min:3',
            'year_published' => 'required'
        ]);

        // Simpan data buku ke dalam table book in db (Dari Book Model)
        Book::create($validated);
        return redirect()->route('book.index')->with('success', 'Book Successfully Added !');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $book = Book::all();
         // Access Book to find if book ID is found or not
        $book_detail = Book::findOrfail($id);
        // Return view page
            // Compact transform data into string array
        return view('book.index', compact('book','book_detail'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Semak data dari form (mesti isi title, author, dan year)
        $validated = $request->validate([
            'title' => 'required|min:3',
            'author' => 'required|min:3',
            'year_published' => 'required'
        ]);

        // Simpan data buku ke dalam table book in db (Dari Book Model)
        Book::where('id', $id)->update($validated);
        return redirect()->route('book.index')->with('success', 'Book Edited Successfully !');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $book_detail = Book::findOrfail($id);
        $book_detail->delete();
        return redirect()->route('book.index')->with('success', 'Book Deleted Successfully !');
    }   
}
