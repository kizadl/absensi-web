<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMahasiswaRequest;
use App\Http\Requests\Admin\UpdateMahasiswaRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->string('q')->toString();

        $mahasiswa = User::where('role', 'mahasiswa')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('nim', 'like', "%{$search}%")
                      ->orWhere('username', 'like', "%{$search}%");
                });
            })
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.mahasiswa.index', compact('mahasiswa', 'search'));
    }

    public function create()
    {
        return view('admin.mahasiswa.create');
    }

    public function store(StoreMahasiswaRequest $request)
    {
        $data = $request->validated();
        $data['role'] = 'mahasiswa';
        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()->route('admin.mahasiswa.index')
            ->with('status', 'Mahasiswa berhasil ditambahkan.');
    }

    public function edit(User $mahasiswa)
    {
        abort_unless($mahasiswa->role === 'mahasiswa', 404);

        return view('admin.mahasiswa.edit', compact('mahasiswa'));
    }

    public function update(UpdateMahasiswaRequest $request, User $mahasiswa)
    {
        abort_unless($mahasiswa->role === 'mahasiswa', 404);

        $mahasiswa->update($request->validated());

        return redirect()->route('admin.mahasiswa.index')
            ->with('status', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(User $mahasiswa)
    {
        abort_unless($mahasiswa->role === 'mahasiswa', 404);

        $mahasiswa->delete();

        return redirect()->route('admin.mahasiswa.index')
            ->with('status', 'Mahasiswa berhasil dihapus.');
    }

    public function resetPassword(Request $request, User $mahasiswa)
    {
        abort_unless($mahasiswa->role === 'mahasiswa', 404);

        $request->validate([
            'password' => ['required', 'confirmed', \Illuminate\Validation\Rules\Password::min(8)],
        ]);

        $mahasiswa->update(['password' => Hash::make($request->input('password'))]);

        return redirect()->route('admin.mahasiswa.index')
            ->with('status', 'Password mahasiswa berhasil direset.');
    }
}
