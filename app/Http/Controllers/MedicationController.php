<?php

namespace App\Http\Controllers;

use App\Models\Medication;
use App\Models\MedicationLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class MedicationController extends Controller
{
    public function index()
    {
        $medication = Medication::where('user_id', Auth::id())
            ->where('is_active', true)
            ->first();
        
        $logs = collect();
        if ($medication) {
            $logs = MedicationLog::where('medication_id', $medication->id)
                ->orderBy('log_date', 'desc')
                ->paginate(30);
        }
        
        return view('medications.index', compact('medication', 'logs'));
    }

    public function create()
    {
        return view('medications.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
            'reminder_time' => 'required|date_format:H:i',
        ]);

        $startDate = Carbon::parse($validated['start_date']);
        $endDate = $startDate->copy()->addMonths(6);

        $medication = Medication::create([
            'user_id' => Auth::id(),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'reminder_time' => $validated['reminder_time'],
            'is_active' => true,
            'total_days' => 180,
        ]);

        return redirect()->route('medications.index')
            ->with('success', 'Jadwal pengobatan berhasil dibuat.');
    }

    public function logMedication(Request $request, Medication $medication)
    {
        if ($medication->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'log_date' => 'required|date',
            'is_taken' => 'required|boolean',
            'notes' => 'nullable|string',
        ]);

        $log = MedicationLog::updateOrCreate(
            [
                'medication_id' => $medication->id,
                'log_date' => $validated['log_date'],
            ],
            [
                'is_taken' => $validated['is_taken'],
                'taken_time' => $validated['is_taken'] ? now() : null,
                'notes' => $validated['notes'] ?? null,
            ]
        );

        return back()->with('success', 'Log pengobatan berhasil disimpan.');
    }
}
