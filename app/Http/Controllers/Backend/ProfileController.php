<?php

namespace App\Http\Controllers\Backend;

use App\Models\activity_log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ProfileController
{
    public function edit(Request $request)
    {
        return view('backend.profile');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'new_password' => 'nullable|min:6|confirmed',
        ]);

        $oldName = $user->name;

        $user->name = $request->name;
        $user->email = $request->email;

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads/profiles'), $imageName);
            $user->image = 'uploads/profiles/' . $imageName;
        }

        // Handle password change
        if ($request->filled('new_password')) {
            $user->password = Hash::make($request->new_password);
        }

        $user->save();

        // Log activity
        activity_log::create([
            'user_id' => $user->id,
            'action' => 'updated',
            'model_id' => (string) $user->id,
            'model_name' => 'profile',
            'old_values' => json_encode(['name' => $oldName]),
            'new_values' => json_encode(['name' => $user->name, 'password_changed' => $request->filled('new_password')]),
            'ip_address' => $request->ip(),
        ]);

        return back()->with('success', 'Profile updated successfully!');
    }
}
