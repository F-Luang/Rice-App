<?php

namespace App\Http\Controllers;

use App\Models\Rice;
use Illuminate\Http\Request;

class RiceController extends Controller
{
    /**
     * Display a listing of the rice products.  
     */
    public function index()
    {
        // We call it 'riceItems' to match the @foreach in index.blade.php
        $riceItems = Rice::all();
        return view('rice.index', compact('riceItems'));
    }

    /**
     * Store a newly created rice product in the database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price_per_kg' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string'
        ]);

        Rice::create($validated);

        return redirect()->route('rice.index')->with('success', 'Rice variety added successfully!');
    }

    /**
     * Remove the specified rice product from the database.
     */
    public function destroy($id)
    {
        $rice = Rice::findOrFail($id);
        $rice->delete();

        return redirect()->route('rice.index')->with('success', 'Rice variety deleted successfully!');
    }
    // app/Http/Controllers/RiceController.php

    public function edit($id)
    {
        $rice = Rice::findOrFail($id);
        return view('rice.edit', compact('rice'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price_per_kg' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string'
        ]);

        $rice = Rice::findOrFail($id);
        $rice->update($validated);

        return redirect()->route('rice.index')->with('success', 'Rice updated successfully!');
    }
    public function restock(Request $request)
    {
        $request->validate([
            'rice_id' => 'required|exists:rice,id',
            'added_stock' => 'required|numeric|min:1',
        ]);

        $rice = Rice::findOrFail($request->rice_id);

        // Logic: Current Stock + Added Stock
        $rice->increment('stock', $request->added_stock);

        return back()->with('success', "Successfully added {$request->added_stock}kg to {$rice->name} stock!");
    }
}