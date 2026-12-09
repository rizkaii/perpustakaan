<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\UploadedFile;
use Illuminate\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(): View
    {
        $members = Member::with('user')->latest()->get();
        $availableUsers = User::where('role', 'user')
            ->whereDoesntHave('member')
            ->orderBy('name')
            ->get();

        return view('members.index', compact('members', 'availableUsers'));
    }

    public function create(Request $request): View
    {
        $users = User::where('role', 'user')
            ->whereDoesntHave('member')
            ->orderBy('name')
            ->get();

        $selectedUserId = $request->query('user_id');

        return view('members.create', compact('users', 'selectedUserId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                Rule::exists('users', 'id')->where(fn ($q) => $q->where('role', 'user')),
                'unique:members,user_id',
            ],
            'nama'    => 'required|string|max:150',
            'email'   => [
                'required',
                'email',
                'max:100',
                'unique:members,email',
                Rule::unique('users', 'email')->ignore($request->input('user_id')),
            ],
            'no_telp' => 'nullable|string|max:20',
            'alamat'  => 'nullable|string',
            'foto'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status'  => 'required|in:active,inactive',
        ]);

        $user = User::findOrFail($validated['user_id']);

        $member = new Member();
        $validated['no_anggota'] = $member->generateNoAnggota();

        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            $validated['foto'] = $this->storeFoto($request->file('foto'));
        }

        DB::transaction(function () use ($validated, $user) {
            Member::create($validated);

            // Sinkronkan nama dan email ke tabel users agar konsisten
            $user->update([
                'name'  => $validated['nama'],
                'email' => $validated['email'],
            ]);
        });

        return redirect()->route('members.index')
            ->with('success', 'Anggota berhasil ditambahkan dan dihubungkan dengan akun user.');
    }

    public function show(Member $member): View
    {
        $member->load('user');
        return view('members.show', compact('member'));
    }

    public function edit(Member $member): View
    {
        $member->load('user');
        $users = User::where('role', 'user')
            ->where(function ($query) use ($member) {
                $query->whereDoesntHave('member')
                    ->orWhere('id', $member->user_id);
            })
            ->orderBy('name')
            ->get();

        return view('members.edit', compact('member', 'users'));
    }

    public function update(Request $request, Member $member): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => [
                'required',
                Rule::exists('users', 'id')->where(fn ($q) => $q->where('role', 'user')),
                Rule::unique('members', 'user_id')->ignore($member->id),
            ],
            'nama'    => 'required|string|max:150',
            'email'   => [
                'required',
                'email',
                'max:100',
                Rule::unique('members', 'email')->ignore($member->id),
                Rule::unique('users', 'email')->ignore($request->input('user_id')),
            ],
            'no_telp' => 'nullable|string|max:20',
            'alamat'  => 'nullable|string',
            'foto'    => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status'  => 'required|in:active,inactive',
        ]);

        if ($request->hasFile('foto') && $request->file('foto')->isValid()) {
            $this->deleteFoto($member->foto);
            $validated['foto'] = $this->storeFoto($request->file('foto'));
        }

        $user = User::findOrFail($validated['user_id']);

        DB::transaction(function () use ($member, $validated, $user) {
            $member->update($validated);

            // Sinkronkan nama dan email ke akun user terkait
            $user->update([
                'name'  => $validated['nama'],
                'email' => $validated['email'],
            ]);
        });

        return redirect()->route('members.index')
            ->with('success', 'Data anggota dan sinkronisasi akun user berhasil diperbarui.');
    }

    public function destroy(Member $member): RedirectResponse
    {
        $activeBorrowings = $member->activeBorrowings()->count();
        if ($activeBorrowings > 0) {
            return back()->with('error', 'Tidak dapat menghapus anggota yang masih memiliki peminjaman aktif.');
        }

        $this->deleteFoto($member->foto);
        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Keanggotaan berhasil dihapus (akun user tetap ada dan dapat didaftarkan ulang).');
    }

    private function storeFoto(UploadedFile $file): string
    {
        $directory = public_path('images/members');
        File::ensureDirectoryExists($directory);

        $extension = $file->getClientOriginalExtension() ?: $file->guessExtension() ?: 'jpg';
        $filename = Str::random(40) . '.' . strtolower($extension);
        $file->move($directory, $filename);

        return 'images/members/' . $filename;
    }

    private function deleteFoto(?string $path): void
    {
        if (!$path) {
            return;
        }

        $normalized = ltrim(str_replace('\\', '/', $path), '/');

        if (File::exists(public_path($normalized))) {
            File::delete(public_path($normalized));
        }

        if (File::exists(public_path('images/' . $normalized))) {
            File::delete(public_path('images/' . $normalized));
        }

        if (Storage::disk('public')->exists($normalized)) {
            Storage::disk('public')->delete($normalized);
        }
    }
}
