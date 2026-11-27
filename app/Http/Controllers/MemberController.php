<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class MemberController extends Controller
{
    public function index(): View
    {
        $members = Member::with('user')->latest()->get();
        $users = \App\Models\User::where('role', 'user')
            ->whereDoesntHave('member')
            ->get();
        return view('members.index', compact('members', 'users'));
    }

    public function create(): View
    {
        $users = \App\Models\User::where('role', 'user')
            ->whereDoesntHave('member')
            ->get();
        return view('members.create', compact('users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id'     => 'required|exists:users,id|unique:members,user_id',
            'nama'        => 'required|string|max:150',
            'email'       => 'required|email|max:100|unique:members,email',
            'no_telp'     => 'nullable|string|max:20',
            'alamat'      => 'nullable|string',
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status'      => 'required|in:active,inactive',
        ]);

        // Generate nomor anggota otomatis
        $member = new Member();
        $validated['no_anggota'] = $member->generateNoAnggota();

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('members', 'public');
        }

        Member::create($validated);

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function show(Member $member): View
    {
        return view('members.show', compact('member'));
    }

    public function edit(Member $member): View
    {
        $users = \App\Models\User::where('role', 'user')
            ->where(function($query) use ($member) {
                $query->whereDoesntHave('member')
                      ->orWhere('id', $member->user_id);
            })
            ->get();
        return view('members.edit', compact('member', 'users'));
    }

    public function update(Request $request, Member $member): RedirectResponse
    {
        $validated = $request->validate([
            'user_id'     => 'required|exists:users,id|unique:members,user_id,' . $member->id,
            'nama'        => 'required|string|max:150',
            'email'       => 'required|email|max:100|unique:members,email,' . $member->id,
            'no_telp'     => 'nullable|string|max:20',
            'alamat'      => 'nullable|string',
            'foto'        => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status'      => 'required|in:active,inactive',
        ]);

        if ($request->hasFile('foto')) {
            // Hapus foto lama jika ada
            if ($member->foto) {
                Storage::disk('public')->delete($member->foto);
            }
            $validated['foto'] = $request->file('foto')->store('members', 'public');
        }

        $member->update($validated);

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil diperbarui.');
    }

    public function destroy(Member $member): RedirectResponse
    {
        // Cek apakah member masih punya peminjaman aktif
        $activeBorrowings = $member->activeBorrowings()->count();
        if ($activeBorrowings > 0) {
            return back()->with('error', 'Tidak dapat menghapus anggota yang masih memiliki peminjaman aktif.');
        }

        if ($member->foto) {
            Storage::disk('public')->delete($member->foto);
        }

        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil dihapus.');
    }
}
