<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tmp = Book::all();
        return response()->json($tmp);
    }

  
    public function store(Request $request)
    {
          $data = $request->validate([
                'title' =>'required|string|min:3|max:50',
                'price' => 'required|numeric|min:0',
                'publish_year' => 'nullable|digits:4|integer',
                'isbn'=> 'required|string|max:20',
                'category_id' => 'nullable|integer',
        ]);

        $tmp =Book::create($data);
        return response()->json($tmp,201);
    }


    public function show(string $id)
    {
        $tmp = Book::findOrFail($id);
        return $tmp;
    }

    public function update(Request $request, string $id)
    {
         $tmp = Book::findOrFail($id);

         $data = $request->validate([
                'title' =>'sometimes|string|min:3|max:50',
                'price' => 'sometimes|numeric|min:0',
                'publish_year' => 'nullable|digits:4|integer',
                'isbn'=> 'sometimes|string|max:20',
                'category_id' => 'nullable|integer',
        ]);

        $tmp->update($data);
        return response()->json($tmp);
    }

 
    public function destroy(string $id)
    {
        $tmp = Book::findOrFail($id);
        $tmp->delete();
        return response()->json(['message'=> 'Book deleted']);
    }
}
