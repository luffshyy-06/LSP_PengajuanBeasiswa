<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AccountStatusController extends Controller
{
    public function index(Request $request)
    {
        $applicant = $request->user()->applicant;

        if (!$applicant) {
            abort(404);
        }

        return view('applicant.account-status', compact('applicant'));
    }
}
