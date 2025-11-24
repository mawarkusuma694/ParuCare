<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function index()
    {
        $doctors = Doctor::where('is_active', true)
            ->orderBy('satisfaction_rate', 'desc')
            ->orderBy('experience_years', 'desc')
            ->get();
        
        return view('doctors.index', compact('doctors'));
    }
}
