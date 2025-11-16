<?php

namespace App\Http\Controllers;

use App\Models\Books;
use Illuminate\Http\Request;

class BooksController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('query');

        $books = Books::where('title', 'LIKE', "%{$query}%")
            ->orWhere('author', 'LIKE', "%{$query}%")
            ->orWhere('genre', 'LIKE', "%{$query}%")
            ->get();

        return view('booklist', compact('books'));
    }
    public function index()
    {
        $books = Books::all();
        return view('booklist', compact('books'));
    }

    public function create()
    {
        return view('addbooks');
    }
    public function store(Request $request)
    {
        // Ensure the directory exists
        if (!file_exists(public_path('profileUploads'))) {
            mkdir(public_path('profileUploads'), 0777, true); // Use 0777 for Windows compatibility
        }

        // Validate the request
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'published_year' => 'required|integer',
            'published_date' => 'required|date', // Add validation for published_date
            'author_image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate image
        ]);

        // Handle the image upload
        if ($request->hasFile('author_image')) {
            $image = $request->file('author_image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('profileUploads'), $imageName);
            $validated['author_image'] = 'profileUploads/' . $imageName;
        }

        // Save the book to the database
        Books::create($validated);

        return redirect('/')->with('success', 'Book added successfully!');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'published_year' => 'required|integer',
            'published_date' => 'required|date',
            'author_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
    
        $book = Books::findOrFail($id);
    
        // Handle the image upload if a new image is provided
        if ($request->hasFile('author_image')) {
            $image = $request->file('author_image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('profileUploads'), $imageName);
            $validated['author_image'] = 'profileUploads/' . $imageName;
        }
    
        $book->update($validated);
    
        return redirect('/')->with('success', 'Book updated successfully!');
    }

    public function destroy($id)
    {
        $book = Books::findOrFail($id);
        $book->delete();

        return redirect('/')->with('success', 'Book deleted successfully!');
    }
}

// database seeder class