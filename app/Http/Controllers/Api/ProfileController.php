<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        return response()->json([
            'user' => $request->user()->load('customer'),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'name' => 'required|max:255',
            'phone' => 'required|max:15',
            'address' => 'required',
            'password' => 'nullable|min:6',
        ]);

        $userData = [
            'name' => $request->name,
        ];

        if ($request->filled('password')) {
            $userData['password'] = $request->password;
        }

        $user->update($userData);

        $user->customer->update([
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        return response()->json([
            'message' => 'Profile berhasil diperbarui',
            'user' => $user->load('customer'),
        ]);
    }
}