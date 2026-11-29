<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use Illuminate\Http\Request;

class ScholarshipController extends Controller
{
    public function index()
    {
        $scholarships = Scholarship::open()->orderBy('closes_at')->paginate(10);

        return view('applicant.scholarships.index', compact('scholarships'));
    }

    public function show(Request $request, Scholarship $scholarship)
    {
        $application = $request->user()->applicant->applications()
            ->where('scholarship_id', $scholarship->id)
            ->first();

        return view('applicant.scholarships.show', compact('scholarship', 'application'));
    }
}
