<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class KostController extends Controller
{
    public const FACILITIES_LIST = [
        'WiFi Cepat',
        'AC',
        'Kamar Mandi Dalam',
        'Water Heater',
        'Kasur & Bantal',
        'Lemari Pakaian',
        'Meja & Kursi Belajar',
        'Dapur Bersama',
        'Kulkas Bersama',
        'Mesin Cuci / Laundry',
        'Area Jemur',
        'Parkir Motor',
        'Parkir Mobil',
        'CCTV 24 Jam',
        'Akses 24 Jam',
        'Penjaga / Keamanan Kos',
    ];

    public function index()
    {
        $kosts = Kost::withCount('rooms')->latest()->get();

        $regions =$kosts
            ->map(fn ($k) => RoomController::splitArea($k->area)['region'])
            ->filter()
            ->unique()
            ->values();

        return view('admin.kosts.index', compact('kosts', 'regions'));
    }

    public function create(Request $request)
    {
        $allKosts = Kost::select('area')->get();

        $existingRegions =$allKosts
            ->map(fn ($k) => RoomController::splitArea($k->area)['region'])
            ->filter()
            ->unique()
            ->values();

        $defaultRegion = $request->query('region', 'Bogor');$defaultSublocation = $request->query('sublocation', '');$facilitiesList = self::FACILITIES_LIST;

        return view('admin.kosts.create', compact(
            'existingRegions',
            'defaultRegion',
            'defaultSublocation',
            'facilitiesList'
        ));
    }

    public function store(Request $request)
    {
        $validated =$request->validate([
            'name' => 'required|string|max:120',
            'region' => 'required|string|max:100',
            'sublocation' => 'nullable|string|max:120',
            'address' => 'nullable|string|max:500',
            'facilities' => 'nullable|array',
            'facilities.*' => 'string|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $region = trim($validated['region']);$sublocation = trim((string) ($validated['sublocation'] ?? ''));$formattedArea = $sublocation !== '' ? ($region . ' | ' . $sublocation) :$region;

        $facilitiesText = !empty($validated['facilities'])
            ? implode(', ', $validated['facilities'])
            : null;

        $baseSlug = Str::slug($validated['name']) ?: 'kost';
        $slug =$baseSlug;
        $counter = 1;

        while (Kost::where('slug', $slug)->exists()) {$slug = $baseSlug . '-' .$counter++;
        }

        $imagePath = 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800';
        if ($request->hasFile('image')) {
            $imagePath =$request->file('image')->store('kosts', 'public');
        }

        Kost::create([
            'name' => $validated['name'],
            'slug' => $slug,
            'area' => $formattedArea,
            'address' => $validated['address'] ?? null,
            'description' => $facilitiesText,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.kosts.index')->with('success', 'Kost baru di area ' . $region . ' berhasil ditambahkan.');
    }

    public function edit(Kost $kost)
    {
        $allKosts = Kost::select('area')->get();

        $existingRegions =$allKosts
            ->map(fn ($k) => RoomController::splitArea($k->area)['region'])
            ->filter()
            ->unique()
            ->values();

        $parsed = RoomController::splitArea($kost->area);$facilitiesList = self::FACILITIES_LIST;
        $selectedFacilities = array_filter(array_map('trim', explode(',', (string)$kost->description)));

        return view('admin.kosts.edit', compact(
            'kost',
            'existingRegions',
            'parsed',
            'facilitiesList',
            'selectedFacilities'
        ));
    }

    public function update(Request $request, Kost$kost)
    {
        $validated =$request->validate([
            'name' => 'required|string|max:120',
            'region' => 'required|string|max:100',
            'sublocation' => 'nullable|string|max:120',
            'address' => 'nullable|string|max:500',
            'facilities' => 'nullable|array',
            'facilities.*' => 'string|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $region = trim($validated['region']);$sublocation = trim((string) ($validated['sublocation'] ?? ''));$formattedArea = $sublocation !== '' ? ($region . ' | ' . $sublocation) :$region;

        $facilitiesText = !empty($validated['facilities'])
            ? implode(', ', $validated['facilities'])
            : null;

        $imagePath =$kost->image;
        if ($request->hasFile('image')) {
            if ($kost->image && !Str::startsWith($kost->image, ['http://', 'https://'])) {
                $oldClean = ltrim(preg_replace('#^(storage/\vert{}public/)#', '', $kost->image), '/');
                Storage::disk('public')->delete($oldClean);
            }
            $imagePath =$request->file('image')->store('kosts', 'public');
        }

        $kost->update([
            'name' => $validated['name'],
            'area' => $formattedArea,
            'address' => $validated['address'] ?? null,
            'description' => $facilitiesText,
            'image' => $imagePath,
        ]);

        return redirect()->route('admin.kosts.index')->with('success', 'Data kost berhasil diperbarui.');
    }

    public function destroy(Kost $kost)
    {
        if ($kost->image && !Str::startsWith($kost->image, ['http://', 'https://'])) {
            $oldClean = ltrim(preg_replace('#^(storage/\vert{}public/)#', '', $kost->image), '/');
            Storage::disk('public')->delete($oldClean);
        }

        $kost->delete();
        return redirect()->route('admin.kosts.index')->with('success', 'Properti kos berhasil dihapus.');
    }
}