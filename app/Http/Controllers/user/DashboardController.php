<?php

namespace App\Http\Controllers\user;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DashboardController extends Controller
{
    public function index()
    {
        return view('user.dashboard');
    }

    public function updateProfile(Request $request)
    {
        abort_unless(in_array($request->user()->role, ['student', 'employee', 'user'], true), 403);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($request->user()->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $request->user()->update($validated);

        return redirect()->route('dashboard')->with('success', 'Profile updated successfully.');
    }
}
