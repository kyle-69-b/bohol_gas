<?php
// app/Http/Controllers/StationController.php

namespace App\Http\Controllers;

use App\Models\Station;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class StationController extends Controller
{
    public function index()
    {
        $stations = Station::where('is_active', true)->orderBy('municipality')->orderBy('name')->get();
        return view('stations.index', compact('stations'));
    }

    public function show($id)
    {
        $station = Station::with(['priceReports' => function ($query) {
            $query->where('status', 'approved')
                  ->orderBy('created_at', 'desc')
                  ->limit(10);
        }])->findOrFail($id);

        // Generate QR if not yet created
        if (!$station->qr_code || !Storage::disk('public')->exists($station->qr_code)) {
            $url      = route('report.create') . '?station=' . $station->id;
            $filename = 'qrcodes/station-' . $station->id . '.png';

            Storage::disk('public')->put($filename, QrCode::format('png')->size(300)->generate($url));
            $station->update(['qr_code' => $filename]);
        }

        return view('stations.show', compact('station'));
    }

    public function downloadQr($id)
    {
        $station = Station::findOrFail($id);

        if (!$station->qr_code || !Storage::disk('public')->exists($station->qr_code)) {
            abort(404, 'QR code not found.');
        }

        return response()->download(
            storage_path('app/public/' . $station->qr_code),
            'station-' . $id . '-qr.png'
        );
    }
}
