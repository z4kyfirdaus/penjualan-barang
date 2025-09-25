<?php

namespace App\Http\Controllers;

use PDF;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('user.index', compact('users'));

            $customers = User::where('role','user')->paginate(20);
    return view('admin.user.index', compact('customers'));
    }

    public function create()
    {
        return view('admin.user.create');
    }

    public function store(Request $req)
    {
        User::create([
            "name"     => $req->name,
            "email"    => $req->email,
            "password" => bcrypt($req->password), // hash password
        ]);

        return redirect()->route('admin.user.index')
                         ->with('success', 'User berhasil ditambahkan.');
    }

    public function show($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.show', compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('admin.user.edit', compact('user'));
    }

    public function update(Request $req, $id)
    {
        $user = User::findOrFail($id);

        $user->name  = $req->name;
        $user->email = $req->email;

        // update password kalau diisi
        if ($req->filled('password')) {
            $user->password = bcrypt($req->password);
        }

        $user->save();

        return redirect()->route('admin.user.index')
                         ->with('success', 'User berhasil diupdate.');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('admin.user.index')
                         ->with('success', 'User berhasil dihapus.');
    }

    // public function cetakpdf()
    // {
    //     $users = User::all();
    //     $pdf = PDF::loadView('admin.user.index', ['users' => $users])
    //               ->setOptions(['defaultFont' => 'sans-serif']);

    //     return $pdf->download('laporan-user-pdf.pdf');
    // }

    // khusus user biasa (role:user)
    public function dashboard()
    {
        return view('users.dashboard');
    }
}
