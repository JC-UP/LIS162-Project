<?php

namespace App\Http\Controllers;

use App\Models\Inventory;
use App\Models\Boardgame;
use Illuminate\Http\Request;

class InventoryController extends Controller
{
    public function index()
    {
        $inventories = Inventory::with('boardgame', 'borrowings')->get();
        return view('inventories.index', compact('inventories'));
    }

    public function create()
    {
        $boardgames = Boardgame::all();
        return view('inventories.create', compact('boardgames'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'copy_label' => 'required|string|unique:inventories,copy_label',
            'availability_status' => 'nullable|in:Available,Borrowed,Lost',
            'boardgame_id' => 'required|exists:boardgames,id',
        ]);

        Inventory::create($validated);

        return redirect()->route('inventories.index')
                         ->with('success', 'Inventory copy created successfully.');
    }

    public function show($id)
    {
        $inventory = Inventory::with('boardgame', 'borrowings')->findOrFail($id);
        return view('inventories.show', compact('inventory'));
    }

    public function edit($id)
    {
        $inventory = Inventory::findOrFail($id);
        $boardgames = Boardgame::all();
        return view('inventories.edit', compact('inventory', 'boardgames'));
    }

    public function update(Request $request, $id)
    {
        $inventory = Inventory::findOrFail($id);
        $inventory->update($request->all());

        return redirect()->route('inventories.index')
                         ->with('success', 'Inventory updated successfully.');
    }

    public function destroy($id)
    {
        Inventory::findOrFail($id)->delete();
        return redirect()->route('inventories.index')
                         ->with('success', 'Inventory deleted successfully.');
    }
}