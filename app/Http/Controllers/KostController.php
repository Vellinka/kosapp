<?php

namespace App\Http\Controllers;

use App\Models\Kost;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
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

    public const FACILITY_ICONS = [
        'WiFi Cepat' => 'bi-wifi',
        'AC' => 'bi-snow',
        'Kamar Mandi Dalam' => 'bi-droplet-fill',
        'Water Heater' => 'bi-thermometer-sun',
        'Kasur & Bantal' => 'bi-hospital',
        'Lemari Pakaian' => 'bi-door-closed-fill',
        'Meja & Kursi Belajar' => 'bi-lamp-fill',
        'Dapur Bersama' => 'bi-fire',
        'Kulkas Bersama' => 'bi-box-seam-fill',
        'Mesin Cuci / Laundry' => 'bi-recycle',
        'Area Jemur' => 'bi-brightness-high-fill',
        'Parkir Motor' => 'bi-bicycle',
        'Parkir Mobil' => 'bi-car-front-fill',
        'CCTV 24 Jam' => 'bi-camera-video-fill',
        'Akses 24 Jam' => 'bi-key-fill',
        'Penjaga / Keamanan Kos' => 'bi-shield-check',
    ];

    public static function getFacilityIcon(string $facility): string
    {
        return self::FACILITY_ICONS[trim($facility)] ?? 'bi-check-circle-fill';
    }

    public function index()
    {
        $kosts = Kost::withCount('rooms')->latest()->get();

        $regions = $kosts
            ->map(fn ($k) => RoomController::splitArea($k->area)['region'])
            ->filter()
            ->unique()
            ->values();

        return view('admin.kosts.index', compact('kosts', 'regions'));
    }

    public function create(Request $request)
    {
        $allKosts = Kost::select('area')->get();

        $existingRegions = $allKosts
            ->map(fn ($k) => RoomController::splitArea($k->area)['region'])
            ->filter()
            ->unique()
            ->values();

        $defaultRegion = $request->query('region', 'Bogor');
        $defaultSublocation = $request->query('sublocation', '');
        $facilitiesList = self::FACILITIES_LIST;

        return view('admin.kosts.create', compact(
            'existingRegions',
            'defaultRegion',
            'defaultSublocation',
            'facilitiesList'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'region' => 'required|string|max:100',
            'sublocation' => 'nullable|string|max:120',
            'address' => 'nullable|string|max:500',
            'facilities' => 'nullable|array',
            'facilities.*' => 'string|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $region = trim($validated['region']);
        $sublocation = trim((string) ($validated['sublocation'] ?? ''));
        $formattedArea = $sublocation !== '' ? ($region . ' | ' . $sublocation) : $region;

        $facilitiesText = !empty($validated['facilities'])
            ? implode(', ', $validated['facilities'])
            : null;

        $baseSlug = Str::slug($validated['name']) ?: 'kost';
        $slug = $baseSlug;
        $counter = 1;

        while (Kost::where('slug', $slug)->exists()) {
            $slug = $baseSlug . '-' . $counter++;
        }

        $imagePath = 'https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?w=800';
        if ($request->hasFile('image')) {
            $imagePath = $this->uploadKostImage($request->file('image'));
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

        $existingRegions = $allKosts
            ->map(fn ($k) => RoomController::splitArea($k->area)['region'])
            ->filter()
            ->unique()
            ->values();

        $parsed = RoomController::splitArea($kost->area);
        $facilitiesList = self::FACILITIES_LIST;
        $selectedFacilities = array_filter(array_map('trim', explode(',', (string) $kost->description)));

        return view('admin.kosts.edit', compact(
            'kost',
            'existingRegions',
            'parsed',
            'facilitiesList',
            'selectedFacilities'
        ));
    }

    public function update(Request $request, Kost $kost)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:120',
            'region' => 'required|string|max:100',
            'sublocation' => 'nullable|string|max:120',
            'address' => 'nullable|string|max:500',
            'facilities' => 'nullable|array',
            'facilities.*' => 'string|max:100',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $region = trim($validated['region']);
        $sublocation = trim((string) ($validated['sublocation'] ?? ''));
        $formattedArea = $sublocation !== '' ? ($region . ' | ' . $sublocation) : $region;

        $facilitiesText = !empty($validated['facilities'])
            ? implode(', ', $validated['facilities'])
            : null;

        $imagePath = $kost->image;
        if ($request->hasFile('image')) {
            $this->deleteOldKostImage($kost->image);
            $imagePath = $this->uploadKostImage($request->file('image'));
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
        $this->deleteOldKostImage($kost->image);
        $kost->delete();

        return redirect()->route('admin.kosts.index')->with('success', 'Properti kos berhasil dihapus.');
    }

    /**
     * Kompres dan konversi gambar ke Base64 Data URI agar permanen di database Aiven
     */
    private function uploadKostImage($file): string
    {
        $mime = $file->getMimeType();
        $rawContent = file_get_contents($file->getRealPath());

        if (function_exists('imagecreatefromstring')) {
            $srcImage = @imagecreatefromstring($rawContent);
            if ($srcImage !== false) {
                $origW = imagesx($srcImage);
                $origH = imagesy($srcImage);
                $maxW = 800;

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

    /**
     * Hapus file gambar lama jika sebelumnya masih tersimpan secara lokal
     */
    private function deleteOldKostImage(?string $imagePath): void
    {
        if (!$imagePath || Str::startsWith($imagePath, ['http://', 'https://', 'data:image/'])) {
            return;
        }

        $cleanPath = ltrim(preg_replace('#^(storage/|public/)#', '', $imagePath), '/');

        if (File::exists(public_path($cleanPath))) {
            File::delete(public_path($cleanPath));
        }

        if (Storage::disk('public')->exists($cleanPath)) {
            Storage::disk('public')->delete($cleanPath);
        }
    }
}