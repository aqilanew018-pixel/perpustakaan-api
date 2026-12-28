<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
         
    public function index() 
    { 
        $books = Book::all(); 
         return response()->json([ 
            'success' => true, 
            'message' => 'Data buku berhasil diambil', 
            'data' => $books 
        ]); 
    } 

   public function show($id) 
    { 
        $book = Book::findOrFail($id); 
         return response()->json([ 
            'success' => true, 
            'message' => 'Detail buku berhasil diambil', 
            'data' => $book 
        ]); 
    } 

        public function store(Request $request) 
    { 
        $validated = $request->validate([ 
            'judul' => 'required|string|max:255', 
            'author' => 'required|string|max:255', 
            'year' => 'required|integer|min:1900|max:2100', 
            'description' => 'nullable|string' 
        ]); 
 
        $book = Book::create($validated); 
         return response()->json([ 
            'success' => true, 
            'message' => 'Buku berhasil ditambahkan', 
            'data' => $book 
        ], 201); 
    } 

    public function update(Request $request, $id) 
    { 
        $book = Book::findOrFail($id); 
 
        $validated = $request->validate([ 
            'judul' => 'required|string|max:255', 
            'author' => 'required|string|max:255', 
            'year' => 'required|integer|min:1900|max:2100', 
            'description' => 'nullable|string' 
        ]); 
 
        $book->update($validated); 
         return response()->json([ 
            'success' => true, 
            'message' => 'Buku berhasil diperbarui', 
            'data' => $book 
        ]); 
    } 

        public function destroy($id) 
    { 
        $book = Book::findOrFail($id); 
 
        $book->delete(); 
         return response()->json([ 
            'success' => true, 
            'message' => 'Buku berhasil dihapus' 
        ]);     } 
 

 } 


