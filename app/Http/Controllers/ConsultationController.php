<?php

namespace App\Http\Controllers;

use App\Models\Consultation;
use App\Models\ConsultationMessage;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsultationController extends Controller
{
    public function index()
    {
        $consultations = Consultation::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);
        
        return view('consultations.index', compact('consultations'));
    }

    public function create()
    {
        $doctors = Doctor::where('is_active', true)
            ->orderBy('satisfaction_rate', 'desc')
            ->orderBy('experience_years', 'desc')
            ->get();
        
        return view('consultations.create', compact('doctors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'subject' => 'nullable|string|max:255',
        ]);

        $consultation = Consultation::create([
            'user_id' => Auth::id(),
            'doctor_id' => $validated['doctor_id'],
            'subject' => $validated['subject'] ?? 'Konsultasi TBC',
            'status' => 'pending',
        ]);

        return redirect()->route('consultations.show', $consultation)
            ->with('success', 'Konsultasi berhasil dibuat. Silakan mulai chat dengan dokter.');
    }

    public function show(Consultation $consultation)
    {
        if ($consultation->user_id !== Auth::id()) {
            abort(403);
        }

        $messages = ConsultationMessage::where('consultation_id', $consultation->id)
            ->with('sender')
            ->orderBy('created_at', 'asc')
            ->get();

        $consultation->load('doctor');

        return view('consultations.show', compact('consultation', 'messages'));
    }

    public function sendMessage(Request $request, Consultation $consultation)
    {
        if ($consultation->user_id !== Auth::id()) {
            abort(403);
        }

        $validated = $request->validate([
            'message' => 'required|string',
        ]);

        ConsultationMessage::create([
            'consultation_id' => $consultation->id,
            'sender_id' => Auth::id(),
            'message' => $validated['message'],
        ]);

        $consultation->update(['status' => 'active']);

        return back()->with('success', 'Pesan berhasil dikirim.');
    }
}
