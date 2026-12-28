<?php

namespace App\Http\Controllers;

use App\Models\ProfileSiswa;
use Illuminate\Http\Request;

class ProfileSiswaController extends Controller
{
    // GET: Menampilkan semua data siswa
    public function index()
    {
        return response()->json(ProfileSiswa::all(), 200);
    }

    // POST: Menambahkan data siswa baru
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

    // GET: Menampilkan detail 1 siswa berdasarkan ID
    public function show($id)
    {
        $siswa = ProfileSiswa::find($id);

        if (!$siswa) {
            return response()->json(['message' => 'Data siswa tidak ditemukan'], 404);
        }

        return response()->json($siswa, 200);
    }

    // PUT: Mengubah data siswa berdasarkan ID
    public function update(Request $request, $id)
    {
        $siswa = ProfileSiswa::find($id);

        if (!$siswa) {
            return response()->json(['message' => 'Data siswa tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'nis' => 'required|string|unique:profile_siswa,nis,' . $id,
            'kelas' => 'required|string|max:50',
            'jurusan' => 'required|string|max:100',
            'email' => 'required|email|unique:profile_siswa,email,' . $id,
            'alamat' => 'required|string',
        ]);

        $siswa->update($validated);

        return response()->json($siswa, 200);
    }

    // DELETE: Menghapus data siswa berdasarkan ID
    public function destroy($id)
    {
        $siswa = ProfileSiswa::find($id);

        if (!$siswa) {
            return response()->json(['message' => 'Data siswa tidak ditemukan'], 404);
        }

        $siswa->delete();

        return response()->json(['message' => 'Data siswa berhasil dihapus'], 200);
    }
}
