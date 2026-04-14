<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;

class MemberController extends Controller
{
    public function index(Request $request)
{
    $search = $request->query('search');

    $members = Member::when($search, function ($query, $search) {
        $query->where('nama', 'like', "%{$search}%")
              ->orWhere('nis', 'like', "%{$search}%");
    })->paginate(10);

    return view('members.index', compact('members', 'search'));
}

    public function create()
    {
        return view('admin.members.create');
    }

    public function store(Request $request)
    {
        Member::create($request->all());
        return redirect()->route('admin.members.index');
    }

    public function edit(Member $member)
    {
        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $member->update($request->all());
        return redirect()->route('admin.members.index');
    }

    public function destroy(Member $member)
    {
        $member->delete();
        return redirect()->route('admin.members.index');
    }
}
