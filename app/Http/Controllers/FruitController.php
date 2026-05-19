<?php

namespace App\Http\Controllers;

use App\Models\Fruit;
use Illuminate\Http\Request;

class FruitController extends Controller
{
    public function index()
    {
        $fruits = Fruit::latest()->paginate(10);
        return view('fruits.index', compact('fruits'));
    }

    public function create()
    {
        return view('fruits.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price_per_kg' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'availability' => 'boolean',
        ]);

        $validated['user_id'] = auth()->id();
        $validated['availability'] = $request->has('availability');

        Fruit::create($validated);

        return redirect()->route('fruits.index')->with('success', 'Fruit created successfully.');
    }

    public function show(Fruit $fruit)
    {
        return view('fruits.show', compact('fruit'));
    }

    public function edit(Fruit $fruit)
    {
        return view('fruits.edit', compact('fruit'));
    }

    public function update(Request $request, Fruit $fruit)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'price_per_kg' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'availability' => 'boolean',
        ]);

        $validated['availability'] = $request->has('availability');

        $fruit->update($validated);

        return redirect()->route('fruits.index')->with('success', 'Fruit updated successfully.');
    }

    public function destroy(Fruit $fruit)
    {
        $fruit->delete();

        return redirect()->route('fruits.index')->with('success', 'Fruit deleted successfully.');
    }
}
