<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use App\Models\Room;
use Illuminate\Http\Request;

class RoomController extends Controller
{
    public static function splitArea(?string $area): array
    {
        $raw = trim((string) $area);
        if ($raw === '') {
            return ['region' => 'Lainnya', 'sublocation' => '-'];
        }

        if (str_contains($raw, '|')) {
            [$region, $sub] = array_map('trim', explode('|', $raw, 2));
            return [
                'region' => $region !== '' ? $region : 'Lainnya',
                'sublocation' => $sub !== '' ? $sub : $region,
            ];
        }

        if (stripos($raw, 'bogor') !== false) {
            return [
                'region' => 'Bogor',
                'sublocation' => $raw,
            ];
        }

        if (stripos($raw, 'tangerang') !== false) {
            return [
                'region' => 'Tangerang',
                'sublocation' => $raw,
            ];
        }

        return [
            'region' => $raw,
            'sublocation' => $raw,
        ];
    }

    public function catalog(Request $request)
    {
        $allKosts = Kost::withCount([
            'rooms',
            'rooms as available_rooms_count' => function ($query) {
                $query->where('status', 'available');
            },
        ])->get();

        $areas = $allKosts
            ->map(fn ($k) => self::splitArea($k->area)['region'])
            ->filter()
            ->unique()
            ->values();

        $selectedArea = $request->query('area');

        $kosts = $allKosts
            ->when($selectedArea, function ($collection) use ($selectedArea) {
                return $collection->filter(function ($kost) use ($selectedArea) {
                    return self::splitArea($kost->area)['region'] === $selectedArea;
                })->values();
            })
            ->values();

        return view('welcome', compact('kosts', 'areas', 'selectedArea'));
    }

    public function showByKost($slug)
    {
        $kost = Kost::with('rooms')->where('slug', $slug)->firstOrFail();
        $rooms = $kost->rooms;

        return view('kost.show', compact('kost', 'rooms'));
    }

    public function index(Request $request)
    {
        $kostId = $request->query('kost_id');
        $selectedKost = $kostId ? Kost::find($kostId) : null;

        $rooms = Room::with('kost')
            ->when($kostId, function ($query) use ($kostId) {
                $query->where('kost_id', $kostId);
            })
            ->latest()
            ->get();

        return view('rooms.index', compact('rooms', 'selectedKost'));
    }

    public function create(Request $request)
    {
        $kosts = Kost::all();
        $selectedKostId = $request->query('kost_id');
        $selectedKost = $selectedKostId ? Kost::find($selectedKostId) : null;

        return view('rooms.create', compact('kosts', 'selectedKostId', 'selectedKost'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kost_id' => 'nullable|exists:kosts,id',
            'room_number' => 'required|string|max:50',
            'price_per_month' => 'required|numeric|min:0',
            'status' => 'required|string|max:50',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
        ]);

        Room::create($data);

        return redirect()->route('admin.rooms.index', !empty($data['kost_id']) ? ['kost_id' => $data['kost_id']] : [])
            ->with('success', 'Kamar berhasil ditambahkan.');
    }

    public function edit(Room $room)
    {
        $kosts = Kost::all();
        return view('rooms.edit', compact('room', 'kosts'));
    }

    public function update(Request $request, Room $room)
    {
        $data = $request->validate([
            'kost_id' => 'nullable|exists:kosts,id',
            'room_number' => 'required|string|max:50',
            'price_per_month' => 'required|numeric|min:0',
            'status' => 'required|string|max:50',
            'description' => 'nullable|string',
            'image' => 'nullable|string',
        ]);

        $room->update($data);

        return redirect()->route('admin.rooms.index', $room->kost_id ? ['kost_id' => $room->kost_id] : [])
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        $kostId = $room->kost_id;
        $room->delete();

        return redirect()->route('admin.rooms.index', $kostId ? ['kost_id' => $kostId] : [])
            ->with('success', 'Kamar berhasil dihapus.');
    }
}