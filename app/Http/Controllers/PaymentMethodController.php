<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PaymentMethod;


class PaymentMethodController extends Controller
{

    public function index()
    {
        $tmp = PaymentMethod::all();
        return response()->json($tmp);
    }


    public function store(Request $request)
    {
          $data = $request->validate([
                'name' =>'required|string|min:3|max:30',
        ]);

        $tmp =PaymentMethod::create($data);
        return response()->json($tmp,201);
    }

  
    public function show(string $id)
    {
        $tmp = PaymentMethod::findOrFail($id);
        return $tmp;
    }


    public function update(Request $request, string $id)
    {
        $tmp = PaymentMethod::findOrFail($id);

        $data = $request->validate([
                'name' =>'sometimes|string|min:3|max:30',
        ]);

        $tmp->update($data);
        return response()->json($tmp);
    }

    public function destroy(string $id)
    {
        $tmp = PaymentMethod::findOrFail($id);
        $tmp->delete();
        return response()->json(['message'=>'PaymentMethod Deleted']);
    }
}
