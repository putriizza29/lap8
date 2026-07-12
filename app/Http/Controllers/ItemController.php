<?php

namespace App\Http\Controllers;

use App\Models\Item;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    // GET /api/v1/items
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Item::latest()->get(),
        ]);
    }

    // POST /api/v1/items
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $item = Item::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Item berhasil ditambahkan',
            'data' => $item,
        ], 201);
    }

    // GET /api/v1/items/{item}
    public function show(Item $item)
    {
        return response()->json([
            'success' => true,
            'data' => $item,
        ]);
    }

    // PUT/PATCH /api/v1/items/{item}
    public function update(Request $request, Item $item)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
        ]);

        $item->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Item berhasil diupdate',
            'data' => $item,
        ]);
    }

    // DELETE /api/v1/items/{item}
    public function destroy(Item $item)
    {
        $item->delete();

        return response()->json([
            'success' => true,
            'message' => 'Item berhasil dihapus',
        ]);
    }
}