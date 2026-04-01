<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        // Mengambil user dengan role peminjam (bukan admin)
        $users = User::where('role', 'peminjam')->latest()->get();
        return view('user.index', compact('users'));
    }

    public function destroy($id)
    {
        User::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'Member removed from system.');
    }
}