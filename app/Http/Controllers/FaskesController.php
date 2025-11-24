<?php

namespace App\Http\Controllers;

use App\Models\Faskes;
use Illuminate\Http\Request;

class FaskesController extends Controller
{
    public function index(Request $request)
    {
        $query = Faskes::where('is_active', true);
        
        if ($request->has('type')) {
            $query->where('type', $request->type);
        }
        
        if ($request->has('has_sputum_test') && $request->has_sputum_test) {
            $query->where('has_sputum_test', true);
        }
        
        if ($request->has('has_xray') && $request->has_xray) {
            $query->where('has_xray', true);
        }
        
        $faskes = $query->latest()->paginate(20);
        
        return view('faskes.index', compact('faskes'));
    }

    public function show(Faskes $faskes)
    {
        if (!$faskes->is_active) {
            abort(404);
        }
        
        return view('faskes.show', compact('faskes'));
    }
}
