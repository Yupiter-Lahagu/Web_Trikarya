<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    // =========================
    // TAMPIL DATA
    // =========================
    public function index()
    {
        $users = User::latest()->get();
        return view('users.index', compact('users'));
    }

    // =========================
    // FORM CREATE
    // =========================
    public function create()
    {
        return view('users.create');
    }

    // =========================
    // SIMPAN DATA
    // =========================
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'level' => 'required'
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'level' => $request->level,
            'phone' => $request->phone,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('users.index')
                         ->with('success', 'User berhasil ditambahkan');
    }

    // =========================
    // FORM EDIT
    // =========================
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }

    // =========================
    // UPDATE DATA
    // =========================
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'level' => 'required'
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'level' => $request->level,
            'phone' => $request->phone,
            'alamat' => $request->alamat,
        ]);

        return redirect()->route('users.index')
                         ->with('success', 'User berhasil diupdate');
    }

    // =========================
    // DETAIL DATA
    // =========================
    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('users.show', compact('user'));
    }

    // =========================
    // HAPUS DATA
    // =========================
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')
                         ->with('success', 'User berhasil dihapus');
    }
}