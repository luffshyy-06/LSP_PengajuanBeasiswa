<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Applicant;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        $totalApplicants = Applicant::count();

        $pendingApplicants = Applicant::where(
            'account_status', 'pending'
        )->count();

        $totalScholarships = Scholarship::count();

        $pendingApplications = ScholarshipApplication::where(
            'status', 'pending'
        )->count();

        $pendingPayments = Payment::where(
            'status', 'pending'
        )->count();

        $totalAdmins = User::where(
            'role', 'admin'
        )->count();

        return view('admin.dashboard', compact(
            'totalApplicants',
            'pendingApplicants',
            'totalScholarships',
            'pendingApplications',
            'pendingPayments',
            'totalAdmins'
        ));
    }
}
