<?php

namespace App\Http\Controllers;

use App\Helpers\ActivityLogger;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $users = User::all();
        return view('pages.users.index', compact('users'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3'],
            'email' => ['required', 'string', 'email', 'unique:users,email'],
            'username' => ['required', 'string', 'min:5', 'unique:users,username'],
            'password' => ['required', 'string', 'min:5'],
        ]);
        try {
            $validated['password'] = Hash::make($validated['password']);
            $user = User::create($validated);
            ActivityLogger::log('Create', 'Create User Dengan Id ' . $user->id);

            return redirect()->back()->with('success', 'Berhasil Menambahkan');
        } catch (\Throwable $th) {
            Log::error('error user add', ['message' => $th->getMessage()]);
            return redirect()->back()->with('error', 'Gagal Menambahkan User');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $user = User::find($id);
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3'],
            'email' => ['required', 'string', 'email', 'unique:users,email,' . $user->id],
            'username' => ['required', 'string', 'min:5', 'unique:users,username,' . $user->id],
            'password' => ['nullable', 'string', 'min:5'], // nullable biar ga wajib update password
        ]);
        try {
            $validated['password'] = Hash::make($validated['password']);
            $user->update($validated);
            ActivityLogger::log('Update', 'Update User Dengan Id ' . $user->id);
            return redirect()->back()->with('success', 'Berhasil Memperbarui Pengguna');
        } catch (\Throwable $th) {
            Log::error('error user add', ['message' => $th->getMessage()]);
            return redirect()->back()->with('error', 'Gagal Memperbarui Pengguna');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $user = User::find($id);
        try {
            DB::beginTransaction();
            ActivityLogger::log('Delete', 'Delete User Dengan Id ' . $user->id);
            $user->delete();
            DB::commit();
            return redirect()->back()->with('success', 'Berhasil Menghapus');
        } catch (\Throwable $th) {
            DB::rollBack();
            Log::error('error user delete', ['message' => $th->getMessage()]);
            return redirect()->back()->with('error', 'Gagal Menghapus Pengguna');
        }
    }
}
