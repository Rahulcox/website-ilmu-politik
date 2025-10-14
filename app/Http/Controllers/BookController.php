<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::latest()->paginate(6);
        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'            => 'required',
            'author'           => 'required',
            'description'      => 'nullable|string|max:1000',
            'publisher'        => 'nullable|string|max:255',
            'year'             => 'nullable|digits:4|numeric',
            'ISBN'             => 'nullable|string|max:255', // Perbaikan: nama field yang konsisten
            'cover_image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'file_pdf'         => 'nullable|mimes:pdf|max:10000',
        ]);

        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')->store('uploads/covers', 'public');
        }

        if ($request->hasFile('file_pdf')) {
            $data['file_pdf'] = $request->file('file_pdf')->store('uploads/books', 'public');
        }

        Book::create($data);

        return redirect()->route('books.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title'            => 'required',
            'author'           => 'required',
            'description'      => 'nullable|string|max:1000',
            'publisher'        => 'nullable|string|max:255',
            'year'             => 'nullable|digits:4|numeric',
            'ISBN'             => 'nullable|string|max:255', // Perbaikan: hapus spasi dan konsisten
            'cover_image'      => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'file_pdf'         => 'nullable|mimes:pdf|max:10000',
        ]);

        // Update cover image jika ada
        if ($request->hasFile('cover_image')) {
            if ($book->cover_image && Storage::disk('public')->exists($book->cover_image)) {
                Storage::disk('public')->delete($book->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')->store('uploads/covers', 'public');
        }

        // Update file PDF jika ada 
        if ($request->hasFile('file_pdf')) {
            if ($book->file_pdf && Storage::disk('public')->exists($book->file_pdf)) {
                Storage::disk('public')->delete($book->file_pdf);
            }
            $data['file_pdf'] = $request->file('file_pdf')->store('uploads/books', 'public');
        }

        $book->update($data);

        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book)
    {
        if ($book->cover_image && Storage::disk('public')->exists($book->cover_image)) {
            Storage::disk('public')->delete($book->cover_image);
        }

        if ($book->file_pdf && Storage::disk('public')->exists($book->file_pdf)) {
            Storage::disk('public')->delete($book->file_pdf);
        }

        $book->delete();

        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus.');
    }
}