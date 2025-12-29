<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\UserType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('userType', 'borrowings')->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $usertypes = UserType::all();
        return view('users.create', compact('usertypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'last_name' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'up_mail' => [
                'required',
                'email',
                'unique:users,up_mail',
                function ($attribute, $value, $fail) {
                    if (! str_ends_with($value, '@up.edu.ph')) {
                        $fail('The '.$attribute.' must be a UP email address.');
                    }
                },
            ],
            'password' => 'required|string|min:8',
            'user_status' => 'nullable|in:Active,Inactive',
            'user_type_id' => 'required|exists:user_types,id',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        User::create($validated);

        return redirect()->route('users.index')
                         ->with('success', 'User created successfully.');
    }

    public function show($id)
    {
        $user = User::with('userType', 'borrowings')->findOrFail($id);
        return view('users.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $usertypes = UserType::all();
        return view('users.edit', compact('user', 'usertypes'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'last_name' => 'required|string|max:255',
            'first_name' => 'required|string|max:255',
            'up_mail' => [
                'required',
                'email',
                "unique:users,up_mail,$id",
                function ($attribute, $value, $fail) {
                    if (! str_ends_with($value, '@up.edu.ph')) {
                        $fail('The '.$attribute.' must be a UP email address.');
                    }
                },
            ],
            'password' => 'nullable|string|min:8',
            'user_status' => 'nullable|in:Active,Inactive',
            'user_type_id' => 'required|exists:user_types,id',
        ]);

        if (!empty($validated['password'])) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']); // keep old password if not updated
        }

        $user->update($validated);

        return redirect()->route('users.index')
                         ->with('success', 'User updated successfully.');
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->route('users.index')
                         ->with('success', 'User deleted successfully.');
    }
}