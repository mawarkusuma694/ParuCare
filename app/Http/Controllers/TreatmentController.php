<?php

namespace App\Http\Controllers;

use App\Models\Treatment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class TreatmentController extends Controller
{
    public function index()
    {
        $treatment = Treatment::where('user_id', Auth::id())
            ->where('status', '!=', 'stopped')
            ->first();
        
        return view('treatments.index', compact('treatment'));
    }

    public function create()
    {
        return view('treatments.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'start_date' => 'required|date',
        ]);

        $startDate = Carbon::parse($validated['start_date']);
        $endDate = $startDate->copy()->addMonths(6);

        $treatment = Treatment::create([
            'user_id' => Auth::id(),
            'start_date' => $startDate,
            'end_date' => $endDate,
            'current_month' => 1,
            'total_months' => 6,
            'status' => 'ongoing',
        ]);

        return redirect()->route('treatments.index')
            ->with('success', 'Data pengobatan berhasil dibuat.');
    }

    public function updateProgress(Request $request, Treatment $treatment)
    {
        if ($treatment->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'current_month' => 'required|integer|min:1|max:6',
            'symptoms' => 'nullable|array',
            'side_effects' => 'nullable|array',
            'notes' => 'nullable|string',
        ]);

        $symptomsLog = $treatment->symptoms_log ?? [];
        $sideEffectsLog = $treatment->side_effects_log ?? [];
        
        $symptomsLog[now()->format('Y-m-d')] = $validated['symptoms'] ?? [];
        $sideEffectsLog[now()->format('Y-m-d')] = $validated['side_effects'] ?? [];

        $treatment->update([
            'current_month' => $validated['current_month'],
            'symptoms_log' => $symptomsLog,
            'side_effects_log' => $sideEffectsLog,
            'notes' => $validated['notes'] ?? $treatment->notes,
        ]);

        if ($treatment->current_month >= 6) {
            $treatment->update(['status' => 'completed']);
        }

        return back()->with('success', 'Progress pengobatan berhasil diperbarui.');
    }
}
