<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        $members = Member::with('user')->get();
        return view('admin.member.index', compact('members'));
    }

    public function create()
    {
        $users = User::all();
        return view('admin.member.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'nama'    => 'required|string|max:255',
            'level'   => 'required|string|max:50',
        ]);

        Member::create($request->all());

        return redirect()->route('admin.member.index')
                         ->with('success', 'Member berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $member = Member::findOrFail($id);
        $users  = User::all();
        return view('admin.member.edit', compact('member', 'users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'nama'    => 'required|string|max:255',
            'level'   => 'required|string|max:50',
        ]);

        $member = Member::findOrFail($id);
        $member->update($request->all());

        return redirect()->route('admin.member.index')
                         ->with('success', 'Member berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $member = Member::findOrFail($id);
        $member->delete();

        return redirect()->route('admin.member.index')
                         ->with('success', 'Member berhasil dihapus.');
    }
}
