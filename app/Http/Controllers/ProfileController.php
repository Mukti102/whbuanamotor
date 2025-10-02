<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function index(){
        $user = auth()->user();
        return view('pages.setting.profile', compact('user'));
    }
    public function profile(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3'],
            'email' => ['required', 'string', 'email', 'unique:users,email,' . $user->id],
            'username' => ['required', 'string', 'min:5', 'unique:users,username,' . $user->id],
            'password' => ['nullable', 'string', 'min:5'],
        ]);
        
        try {
            // photo profile
            if ($request->hasFile('profile')) {
                $request->validate([
                    'profile' => 'max:2048'
                ]);
                $profilePath = $request->file('profile')->store('profiles', 'public');
                $validated['profile'] = $profilePath;
            }

            if (!empty($validated['password'])) {
                $validated['password'] = Hash::make($validated['password']);
            } else {
                unset($validated['password']);
            }

            $user->update($validated);
            return redirect()->back()->with('success', 'Profile updated successfully.');
        } catch (\Throwable $th) {
            return redirect()->back()->with('error', 'Failed to update profile: ' . $th->getMessage());
        }
    }
}
