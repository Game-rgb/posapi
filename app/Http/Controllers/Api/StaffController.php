<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StaffController extends Controller
{
    public function index()
    {
        return User::orderBy('id')->get(['id', 'name', 'email', 'role', 'is_active']);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => ['required', Rule::in(['admin', 'manager', 'cashier'])],
        ]);

       $user = User::create($data);
        $user->refresh();

        return response()->json($user->only(['id', 'name', 'email', 'role', 'is_active']), 201);
    }

    public function toggle(Request $request, User $user)
    {
        if ($request->user()->id === $user->id) {
            return response()->json(['message' => 'You cannot change your own status.'], 422);
        }

        $user->is_active = ! $user->is_active;
        $user->save();

        if (! $user->is_active) {
            $user->tokens()->delete();
        }

        return $user->only(['id', 'name', 'email', 'role', 'is_active']);
    }
}