<?php

namespace App\Http\Controllers;

use App\Models\UserType;
use Illuminate\Http\Request;

class UserTypeController extends Controller
{
    public function index()
    {
        // Show all user types
        $usertypes = UserType::with('users')->get();
        return view('usertypes.index', compact('usertypes'));
    }

    public function create()
    {
        return view('usertypes.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'user_type' => 'required|string|unique:user_types,user_type',
        ]);

        UserType::create($validated);

        return redirect()->route('usertypes.index')
                         ->with('success', 'User type created successfully.');
    }

    public function show($id)
    {
        $usertype = UserType::with('users')->findOrFail($id);
        return view('usertypes.show', compact('usertype'));
    }

    public function edit($id)
    {
        $usertype = UserType::findOrFail($id);
        return view('usertypes.edit', compact('usertype'));
    }

    public function update(Request $request, $id)
    {
        $usertype = UserType::findOrFail($id);
        $usertype->update($request->all());

        return redirect()->route('usertypes.index')
                         ->with('success', 'User type updated successfully.');
    }

    public function destroy($id)
    {
        UserType::findOrFail($id)->delete();
        return redirect()->route('usertypes.index')
                         ->with('success', 'User type deleted successfully.');
    }
}