<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function index()
    {
        return view('members.index');
    }

    public function apiData()
    {
        $members = Member::orderBy('id', 'asc')->get();
        return response()->json($members);
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate([
            'code'    => 'required|unique:members,code',
            'name'    => 'required|min:2',
            'phone'   => 'required|min:8',
            'address' => 'nullable',
        ]);

        Member::create([
            'code'    => $request->code,
            'name'    => $request->name,
            'phone'   => $request->phone,
            'address' => $request->address,
        ]);

        return redirect()->route('members.index')->with(['success' => 'Data Member Berhasil Disimpan!']);
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $member = Member::findOrFail($id);
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'code'    => 'required|unique:members,code,' . $id,
            'name'    => 'required|min:2',
            'phone'   => 'required|min:8',
            'address' => 'nullable',
        ]);

        $member = Member::findOrFail($id);
        $member->update([
            'code'    => $request->code,
            'name'    => $request->name,
            'phone'   => $request->phone,
            'address' => $request->address,
        ]);

        return redirect()->route('members.index')->with(['success' => 'Data Member Berhasil Diubah!']);
    }

    public function destroy(string $id)
    {
        $member = Member::findOrFail($id);
        $member->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data Member Berhasil Dihapus!'
        ]);
    }
}