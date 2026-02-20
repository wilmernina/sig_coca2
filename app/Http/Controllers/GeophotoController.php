<?php

namespace App\Http\Controllers;

use App\Models\Geophoto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class GeophotoController extends Controller
{
    /**
     * Display a listing of the geophotos and the upload form.
     */
    public function index()
    {
        $geophotos = Auth::user()->geophotos()->latest()->get();
        return view('geophotos.index', compact('geophotos'));
    }

    /**
     * Store a newly created geophoto in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'geophoto' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'description' => 'nullable|string|max:500',
        ]);

        $file = $request->file('geophoto');
        $filename = time() . '_' . $file->getClientOriginalName();
        $path = $file->storeAs('public/geophotos', $filename); // Store in storage/app/public/geophotos

        $fullPath = Storage::path($path);
        $exif = $this->getExifData($fullPath);

        $latitude = null;
        $longitude = null;
        $altitude = null;
        $takenAt = null;

        if ($exif) {
            if (isset($exif['GPSLatitude']) && isset($exif['GPSLatitudeRef']) &&
                isset($exif['GPSLongitude']) && isset($exif['GPSLongitudeRef'])) {
                $latitude = $this->getGps($exif['GPSLatitude'], $exif['GPSLatitudeRef']);
                $longitude = $this->getGps($exif['GPSLongitude'], $exif['GPSLongitudeRef']);
            }

            if (isset($exif['GPSAltitude']) && isset($exif['GPSAltitudeRef'])) {
                $altitude = $this->getAltitude($exif['GPSAltitude'], $exif['GPSAltitudeRef']);
            }

            if (isset($exif['DateTimeOriginal'])) {
                $takenAt = date('Y-m-d H:i:s', strtotime($exif['DateTimeOriginal']));
            } elseif (isset($exif['DateTime'])) {
                $takenAt = date('Y-m-d H:i:s', strtotime($exif['DateTime']));
            }
        }

        if (is_null($latitude) || is_null($longitude)) {
            // Handle cases where GPS data is missing, maybe default to 0 or throw an error
            // For now, let's log a warning and set to null to allow saving
            Log::warning("Geophoto uploaded without GPS data: {$filename}");
            // You might want to return an error or set default coordinates here
            // For example: return back()->withErrors('GPS data missing from photo.');
        }


        Auth::user()->geophotos()->create([
            'filename' => $filename,
            'path' => Storage::url($path), // Store public URL
            'latitude' => $latitude ?? 0.0, // Default to 0.0 if not found
            'longitude' => $longitude ?? 0.0, // Default to 0.0 if not found
            'altitude' => $altitude,
            'taken_at' => $takenAt,
            'description' => $request->input('description'),
        ]);

        return redirect()->route('geophotos.index')->with('success', 'Geophoto uploaded successfully!');
    }

    /**
     * Get EXIF data from an image file.
     *
     * @param string $filepath
     * @return array|false
     */
    protected function getExifData(string $filepath)
    {
        if (file_exists($filepath) && is_readable($filepath)) {
            try {
                return exif_read_data($filepath, 'IFD0', true);
            } catch (\Exception $e) {
                Log::error("Error reading EXIF data for {$filepath}: " . $e->getMessage());
                return false;
            }
        }
        return false;
    }

    /**
     * Converts GPS coordinates from EXIF format to decimal degrees.
     *
     * @param array $gpsData
     * @param string $hemisphere
     * @return float
     */
    protected function getGps(array $gpsData, string $hemisphere): float
    {
        $degrees = count($gpsData) > 0 ? $this->gps2Num($gpsData[0]) : 0;
        $minutes = count($gpsData) > 1 ? $this->gps2Num($gpsData[1]) : 0;
        $seconds = count($gpsData) > 2 ? $this->gps2Num($gpsData[2]) : 0;

        $totalSeconds = $minutes * 60 + $seconds;
        $decimalDegrees = $degrees + $totalSeconds / 3600;

        if (strtoupper($hemisphere) == 'S' || strtoupper($hemisphere) == 'W') {
            $decimalDegrees = -$decimalDegrees;
        }

        return (float) $decimalDegrees;
    }

    /**
     * Helper function to convert GPS data from string to float.
     *
     * @param string $coordPart
     * @return float
     */
    protected function gps2Num(string $coordPart): float
    {
        $parts = explode('/', $coordPart);
        if (count($parts) == 1) {
            return (float) $parts[0];
        }
        if (count($parts) == 2) {
            return (float) $parts[0] / (float) $parts[1];
        }
        return 0;
    }

    /**
     * Converts GPS Altitude from EXIF format.
     *
     * @param string $altitudeData
     * @param int $altitudeRef
     * @return float
     */
    protected function getAltitude(string $altitudeData, int $altitudeRef): float
    {
        $altitude = $this->gps2Num($altitudeData);
        if ($altitudeRef == 1) { // 1 indicates altitude is below sea level, so it's negative
            $altitude = -$altitude;
        }
        return (float) $altitude;
    }
}