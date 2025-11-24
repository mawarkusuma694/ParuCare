<?php

namespace App\Http\Controllers;

use App\Models\Screening;
use App\Models\Medication;
use App\Models\Treatment;
use App\Models\Consultation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        
        $latestScreening = Screening::where('user_id', $user->id)
            ->latest()
            ->first();
        
        $activeMedication = Medication::where('user_id', $user->id)
            ->where('is_active', true)
            ->first();
        
        $activeTreatment = Treatment::where('user_id', $user->id)
            ->where('status', 'ongoing')
            ->first();
        
        $pendingConsultations = Consultation::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();
        
        return view('dashboard', compact(
            'latestScreening',
            'activeMedication',
            'activeTreatment',
            'pendingConsultations'
        ));
    }
}
