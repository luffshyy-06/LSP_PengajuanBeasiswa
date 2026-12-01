<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use Illuminate\Http\Request;

class ScholarshipController extends Controller
{
    public function index(Request $request)
    {
        $applicantId = $request->user()->applicant->id;
        $showClosed = $request->query('status') === 'closed';
        $catalogue = $showClosed
            ? Scholarship::closed()->latest('closes_at')->orderByDesc('id')
            : Scholarship::forCatalogue();

        $scholarships = $catalogue
            ->with(['applications' => fn ($query) => $query
                ->select('id', 'scholarship_id')
                ->where('applicant_id', $applicantId)])
            ->paginate(10)
            ->appends($showClosed ? ['status' => 'closed'] : []);

        return view('applicant.scholarships.index', compact('scholarships', 'showClosed'));
    }

    public function show(Request $request, Scholarship $scholarship)
    {
        $application = $request->user()->applicant->applications()
            ->where('scholarship_id', $scholarship->id)
            ->first();

        return view('applicant.scholarships.show', compact('scholarship', 'application'));
    }
}
