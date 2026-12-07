<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RoomController extends Controller
{
    public const DEFAULT_ROOM_IMAGE = 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800';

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
            'kost_id' => 'required|exists:kosts,id',
            'room_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rooms')->where(fn ($query) => $query->where('kost_id', $request->kost_id)),
            ],
            'price_per_month' => 'required|numeric|min:0',
            'status' => 'required|string|max:50',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'room_number.unique' => 'Nomor kamar ini sudah terdaftar di lokasi kos tersebut. Gunakan nomor kamar lain.',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $this->encodeRoomImage($request->file('image'));
        } else {
            $data['image'] = self::DEFAULT_ROOM_IMAGE;
        }

        $data['description'] = trim((string) ($data['description'] ?? ''));

        Room::create($data);

        return redirect()->route('admin.rooms.index', ['kost_id' => $data['kost_id']])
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
            'kost_id' => 'required|exists:kosts,id',
            'room_number' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rooms')
                    ->where(fn ($query) => $query->where('kost_id', $request->kost_id))
                    ->ignore($room->id),
            ],
            'price_per_month' => 'required|numeric|min:0',
            'status' => 'required|string|max:50',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'room_number.unique' => 'Nomor kamar ini sudah terdaftar di lokasi kos tersebut. Gunakan nomor kamar lain.',
        ]);

        if ($request->hasFile('image')) {
            $data['image'] = $this->encodeRoomImage($request->file('image'));
        } else {
            unset($data['image']);
        }

        $data['description'] = trim((string) ($data['description'] ?? ''));

        $room->update($data);

        return redirect()->route('admin.rooms.index', ['kost_id' => $room->kost_id])
            ->with('success', 'Data kamar berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        $kostId = $room->kost_id;
        $room->delete();

        return redirect()->route('admin.rooms.index', $kostId ? ['kost_id' => $kostId] : [])
            ->with('success', 'Kamar berhasil dihapus.');
    }

    private function encodeRoomImage($file): string
    {
        $mime = $file->getMimeType();
        $rawContent = file_get_contents($file->getRealPath());

        if (function_exists('imagecreatefromstring')) {
            $srcImage = @imagecreatefromstring($rawContent);
            if ($srcImage !== false) {
                $origW = imagesx($srcImage);
                $origH = imagesy($srcImage);
                $maxW = 900;

                if ($origW > $maxW) {
                    $newW = $maxW;
                    $newH = (int) round(($origH / $origW) * $maxW);
                    $resized = imagecreatetruecolor($newW, $newH);
                    imagecopyresampled($resized, $srcImage, 0, 0, 0, 0, $newW, $newH, $origW, $origH);
                    imagedestroy($srcImage);
                    $srcImage = $resized;
                }

                ob_start();
                imagejpeg($srcImage, null, 80);
                $compressed = ob_get_clean();
                imagedestroy($srcImage);

                return 'data:image/jpeg;base64,' . base64_encode($compressed);
            }
        }

        return 'data:' . $mime . ';base64,' . base64_encode($rawContent);
    }
}