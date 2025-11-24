<?php

namespace App\Http\Controllers;

use App\Models\EducationContent;
use Illuminate\Http\Request;

class EducationController extends Controller
{
    public function index(Request $request)
    {
        $category = $request->get('category');
        
        $query = EducationContent::where('is_published', true);
        
        if ($category) {
            $query->where('category', $category);
        }
        
        $contents = $query->latest()->paginate(12);
        
        return view('education.index', compact('contents', 'category'));
    }

    public function show(EducationContent $educationContent)
    {
        if (!$educationContent->is_published) {
            abort(404);
        }

        // Increment view count
        $educationContent->increment('view_count');
        
        return view('education.show', compact('educationContent'));
    }
}
