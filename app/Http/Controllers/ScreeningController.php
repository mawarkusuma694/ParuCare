<?php

namespace App\Http\Controllers;

use App\Models\Screening;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScreeningController extends Controller
{
    public function index()
    {
        $screenings = Screening::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);
        
        return view('screenings.index', compact('screenings'));
    }

    public function create()
    {
        return view('screenings.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'cough_duration_days' => 'nullable|integer|min:0',
            'has_fever' => 'nullable|boolean',
            'has_night_sweat' => 'nullable|boolean',
            'has_weight_loss' => 'nullable|boolean',
            'has_chest_pain' => 'nullable|boolean',
            'has_bloody_cough' => 'nullable|boolean',
            'has_contact_with_tb' => 'nullable|boolean',
        ]);

        // Set default values untuk checkbox yang tidak dicentang
        $validated['has_fever'] = $validated['has_fever'] ?? false;
        $validated['has_night_sweat'] = $validated['has_night_sweat'] ?? false;
        $validated['has_weight_loss'] = $validated['has_weight_loss'] ?? false;
        $validated['has_chest_pain'] = $validated['has_chest_pain'] ?? false;
        $validated['has_bloody_cough'] = $validated['has_bloody_cough'] ?? false;
        $validated['has_contact_with_tb'] = $validated['has_contact_with_tb'] ?? false;
        $validated['cough_duration_days'] = $validated['cough_duration_days'] ?? 0;

        // Hitung risiko
        $riskScore = 0;
        
        if (($validated['cough_duration_days'] ?? 0) >= 14) $riskScore += 3;
        elseif (($validated['cough_duration_days'] ?? 0) >= 7) $riskScore += 2;
        elseif (($validated['cough_duration_days'] ?? 0) >= 3) $riskScore += 1;
        
        if ($validated['has_fever']) $riskScore += 2;
        if ($validated['has_night_sweat']) $riskScore += 2;
        if ($validated['has_weight_loss']) $riskScore += 2;
        if ($validated['has_chest_pain']) $riskScore += 1;
        if ($validated['has_bloody_cough']) $riskScore += 4;
        if ($validated['has_contact_with_tb']) $riskScore += 3;

        // Tentukan level risiko
        if ($riskScore >= 10) {
            $riskLevel = 'tinggi';
            $recommendation = 'Segera kunjungi Puskesmas atau fasilitas kesehatan terdekat untuk pemeriksaan lebih lanjut. Gejala yang Anda alami menunjukkan risiko tinggi TBC.';
        } elseif ($riskScore >= 5) {
            $riskLevel = 'sedang';
            $recommendation = 'Disarankan untuk mengunjungi Puskesmas dalam 1-2 hari ke depan untuk pemeriksaan lebih lanjut.';
        } else {
            $riskLevel = 'rendah';
            $recommendation = 'Gejala yang Anda alami menunjukkan risiko rendah. Namun, jika gejala berlanjut lebih dari 2 minggu, disarankan untuk berkonsultasi dengan petugas kesehatan.';
        }

        $validated['user_id'] = Auth::id();
        $validated['risk_level'] = $riskLevel;
        $validated['recommendation'] = $recommendation;

        $screening = Screening::create($validated);

        return redirect()->route('screenings.show', $screening)
            ->with('success', 'Hasil screening berhasil disimpan.');
    }

    public function show(Screening $screening)
    {
        if ($screening->user_id !== Auth::id()) {
            abort(403);
        }
        
        return view('screenings.show', compact('screening'));
    }
}
