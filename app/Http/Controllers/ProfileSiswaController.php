<?php

namespace App\Http\Controllers;

use App\Models\ProfileSiswa;
use Illuminate\Http\Request;

class ProfileSiswaController extends Controller
{
    public function index()
    {
        return response()->json(ProfileSiswa::all(), 200);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|string|unique:profile_siswa,nis',
            'kelas' => 'required|string|max:50',
            'jurusan' => 'required|string|max:100',
            'email' => 'required|email|unique:profile_siswa,email',
            'alamat' => 'required|string',
        ]);

        $siswa = ProfileSiswa::create($validated);

        return response()->json($siswa, 201);
    }

    public function show(ProfileSiswa $profileSiswa)
    {
        return response()->json($profileSiswa, 200);
    }

    public function update(Request $request, ProfileSiswa $profileSiswa)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|string|unique:profile_siswa,nis,' . $profileSiswa->id,
            'kelas' => 'required|string|max:50',
            'jurusan' => 'required|string|max:100',
            'email' => 'required|email|unique:profile_siswa,email,' . $profileSiswa->id,
            'alamat' => 'required|string',
        ]);

        $profileSiswa->update($validated);

        return response()->json($profileSiswa, 200);
    }

    public function destroy(ProfileSiswa $profileSiswa)
    {
        $profileSiswa->delete();

        return response()->json(['message' => 'Data siswa berhasil dihapus'], 200);
    }
}
