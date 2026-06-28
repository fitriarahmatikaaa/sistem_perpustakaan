<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use Illuminate\Http\Request;

class AnggotaController extends Controller
{
    public function index()
    {
        return response()->json(Anggota::all());
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string',
            'nim' => 'required|string|unique:anggota,nim',
            'kelas' => 'required|string',
            'no_hp' => 'nullable|string',
            'alamat' => 'nullable|string',
            'email' => 'nullable|email',
            'foto' => 'nullable|string',
        ]);

        $anggota = Anggota::create($validated);
        return response()->json($anggota, 201);
    }

    public function show($id)
    {
        $anggota = Anggota::with('peminjaman')->find($id);
        if (!$anggota) {
            return response()->json(['message' => 'Anggota tidak ditemukan'], 404);
        }
        return response()->json($anggota);
    }

    public function update(Request $request, $id)
    {
        $anggota = Anggota::find($id);
        if (!$anggota) {
            return response()->json(['message' => 'Anggota tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'nama' => 'sometimes|string',
            'nim' => 'sometimes|string|unique:anggota,nim,' . $id,
            'kelas' => 'sometimes|string',
            'no_hp' => 'nullable|string',
            'alamat' => 'nullable|string',
            'email' => 'nullable|email',
            'foto' => 'nullable|string',
        ]);

        $anggota->update($validated);
        return response()->json($anggota);
    }

    public function destroy($id)
    {
        $anggota = Anggota::find($id);
        if (!$anggota) {
            return response()->json(['message' => 'Anggota tidak ditemukan'], 404);
        }

        $anggota->delete();
        return response()->json(['message' => 'Anggota berhasil dihapus']);
    }
}
