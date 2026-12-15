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
        $books = Book::orderBy('id','desc')->paginate(10); // pagination
    return view('buku.index', compact('books'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('buku.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
    $validated = $request->validate([
        'judul' => 'required|string|max:255',
        'penulis' => 'required|string|max:255',
        'penerbit' => 'required|string|max:255',
        'tahun' => 'nullable|digits:4|integer',
        'cover' => 'nullable|image|mimes:jpg,png|max:2048',
    ]);

    if ($request->hasFile('cover')) {
        $path = $request->file('cover')->store('covers', 'public');
        $validated['cover'] = $path;
    }

    Book::create($validated);

    return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $book = Book::findOrFail($id);
    return view('buku.show', compact('book'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $book = Book::findOrFail($id);
    return view('buku.edit', compact('book'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $book = Book::findOrFail($id);

    $validated = $request->validate([
        'judul'    => 'required|string|max:255',
        'penulis'  => 'required|string|max:255',
        'penerbit' => 'nullable|string|max:255',
        'tahun'    => 'nullable|digits:4|integer',
        'cover'    => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

    $book->update($request->only(['judul', 'penulis', 'penerbit', 'tahun']));

    if ($request->hasFile('cover')) {
        // Simpan file baru
        $newPath = $request->file('cover')->store('covers', 'public');

        // Hapus file lama jika ada
        if ($book->cover) {
            Storage::disk('public')->delete($book->cover);
        }

        // Update path cover
        $book->cover = $newPath;
        $book->save();
    }

    return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
 $book = Book::findOrFail($id);
 if ($book->cover) {
 Storage::disk('public')->delete($book->cover);
 }
 $book->delete();
 return redirect()->route('buku.index')->with('success','Buku berhasil dihapus.');
}
}
