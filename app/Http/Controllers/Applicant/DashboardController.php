<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $applicant = Auth::user()->applicant;

        $totalApplications = ScholarshipApplication::where(
            'applicant_id',
            $applicant->id
        )->count();

        $pendingApplications = ScholarshipApplication::where(
            'applicant_id',
            $applicant->id
        )->where('status', 'pending')->count();

        $approvedApplications = ScholarshipApplication::where(
            'applicant_id',
            $applicant->id
        )->where('status', 'approved')->count();

        $totalPayments = Payment::whereHas(
            'application',
            function ($query) use ($applicant) {
                $query->where('applicant_id', $applicant->id);
            }
        )->count();

        $availableScholarships = Scholarship::where(
            'opens_at', '<=', now()
        )->where(
            'closes_at', '>=', now()
        )->count();

        return view('applicant.dashboard', compact(
            'totalApplications',
            'pendingApplications',
            'approvedApplications',
            'totalPayments',
            'availableScholarships'
        ));
    }
}
