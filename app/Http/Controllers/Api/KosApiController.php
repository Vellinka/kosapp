<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kost;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class KosApiController extends Controller
{
    public function indexKosts()
    {
        $kosts = Kost::withCount('rooms')->latest()->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar data kos berhasil diambil',
            'data' => $kosts,
        ]);
    }

    public function showKost($id)
    {
        $kost = Kost::with('rooms')->find($id);

        if (!$kost) {
            return response()->json([
                'success' => false,
                'message' => 'Data kos tidak ditemukan',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $kost,
        ]);
    }

    public function storeKost(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'area' => 'required|string|max:150',
            'address' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:1000',
        ]);

        $slug = Str::slug($validated['name']) . '-' . rand(100, 999);

        $kost = Kost::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'area' => $validated['area'],
            'address' => $validated['address'] ?? null,
            'description' => $validated['description'] ?? null,
            'image' => 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data kos berhasil ditambahkan via API',
            'data' => $kost,
        ], 201);
    }

    public function updateKost(Request $request, $id)
    {
        $kost = Kost::find($id);
        if (!$kost) {
            return response()->json(['success' => false, 'message' => 'Data kos tidak ditemukan'], 404);
        }

        $validated = $request->validate([
            'name' => 'sometimes|required|string|max:120',
            'area' => 'sometimes|required|string|max:150',
            'address' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:1000',
        ]);

        $kost->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Data kos berhasil diperbarui',
            'data' => $kost,
        ]);
    }

    public function destroyKost($id)
    {
        $kost = Kost::find($id);
        if (!$kost) {
            return response()->json(['success' => false, 'message' => 'Data kos tidak ditemukan'], 404);
        }

        $kost->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data kos berhasil dihapus',
        ]);
    }

    public function indexRooms(Request $request)
    {
        $rooms = Room::with('kost')
            ->when($request->query('kost_id'), fn ($q, $id) => $q->where('kost_id', $id))
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar unit kamar berhasil diambil',
            'data' => $rooms,
        ]);
    }

    public function storeRoom(Request $request)
    {
        $validated = $request->validate([
            'kost_id' => 'required|exists:kosts,id',
            'room_number' => 'required|string|max:50',
            'price_per_month' => 'required|numeric|min:0',
            'status' => 'required|in:available,occupied',
            'description' => 'nullable|string',
        ]);

        $room = Room::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Kamar berhasil ditambahkan via API',
            'data' => $room,
        ], 201);
    }
}