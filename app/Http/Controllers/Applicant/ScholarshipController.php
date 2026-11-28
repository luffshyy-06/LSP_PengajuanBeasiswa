<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;

class ScholarshipController extends Controller
{
    public function index()
    {
        $scholarships = Scholarship::where(
            'opens_at', '<=', now()
        )->where(
            'closes_at', '>=', now()
        )->latest()->paginate(10);

        return view('applicant.scholarships.index', compact('scholarships'));
    }

    public function show($id)
    {
        $scholarship = Scholarship::findOrFail($id);

        return view('applicant.scholarships.show', compact('scholarship'));
    }
}
