<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pengembalian;
use App\Models\Peminjaman;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    public function index()
    {
        $data = Pengembalian::with(['peminjaman.anggota', 'peminjaman.buku'])->get();
        return response()->json($data);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'peminjaman_id' => 'required|exists:peminjaman,id',
            'tanggal_pengembalian' => 'required|date',
            'terlambat' => 'nullable|integer',
            'denda' => 'nullable|integer',
            'keterangan' => 'nullable|string',
        ]);

        $peminjaman = Peminjaman::find($validated['peminjaman_id']);

        if ($peminjaman->status === 'kembali') {
            return response()->json(['message' => 'Buku ini sudah dikembalikan sebelumnya'], 400);
        }

        // Update status peminjaman
        $peminjaman->update([
            'status' => 'kembali',
            'tanggal_kembali' => $validated['tanggal_pengembalian'],
        ]);

        $pengembalian = Pengembalian::create($validated);

        return response()->json([
            'message' => 'Pengembalian berhasil dicatat',
            'data' => $pengembalian
        ], 201);
    }

    public function show($id)
    {
        $pengembalian = Pengembalian::with(['peminjaman.anggota', 'peminjaman.buku'])->find($id);
        if (!$pengembalian) {
            return response()->json(['message' => 'Data pengembalian tidak ditemukan'], 404);
        }
        return response()->json($pengembalian);
    }

    public function update(Request $request, $id)
    {
        $pengembalian = Pengembalian::find($id);
        if (!$pengembalian) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'tanggal_pengembalian' => 'nullable|date',
            'terlambat' => 'nullable|integer',
            'denda' => 'nullable|integer',
            'keterangan' => 'nullable|string',
        ]);

        $pengembalian->update($validated);
        return response()->json($pengembalian);
    }

    public function destroy($id)
    {
        $pengembalian = Pengembalian::find($id);
        if (!$pengembalian) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        $pengembalian->delete();
        return response()->json(['message' => 'Data pengembalian berhasil dihapus']);
    }
}
