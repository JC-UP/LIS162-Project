<?php

namespace App\Http\Controllers;

use App\Models\Boardgame;
use Illuminate\Http\Request;

class BoardgameController extends Controller
{
    public function index()
    {
        $boardgames = Boardgame::all();
        #$boardgames = Boardgame::withTrashed()->get(); // delete the # to function
        return view('boardgames.index', compact('boardgames'));
    }

    public function create()
    {
        return view('boardgames.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|unique:boardgames,title',
            'publisher' => 'nullable|string',
            'genre' => 'nullable|string',
        ]);

        Boardgame::create($validated);

        return redirect()->route('boardgames.index')
                         ->with('success', 'Boardgame created successfully.');
    }

    public function show($id)
    {
        $boardgame = Boardgame::findOrFail($id);
        return view('boardgames.show', compact('boardgame'));
    }

    public function edit($id)
    {
        $boardgame = Boardgame::findOrFail($id);
        return view('boardgames.edit', compact('boardgame'));
    }

    public function update(Request $request, $id)
    {
        $boardgame = Boardgame::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|string|unique:boardgames,title,' . $id,
            'publisher' => 'nullable|string',
            'genre' => 'nullable|string',
        ]);

        $boardgame->update($validated);

        return redirect()->route('boardgames.index')
                         ->with('success', 'Boardgame updated successfully.');
    }

    public function destroy($id)
    {
        $boardgame = Boardgame::findOrFail($id);
        $boardgame->delete();

        return redirect()->route('boardgames.index')
                         ->with('success', 'Boardgame deleted successfully.');
    }

}