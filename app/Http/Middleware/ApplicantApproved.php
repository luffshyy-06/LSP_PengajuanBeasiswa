<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApplicantApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $applicant = $request->user()->applicant;

        if (!$applicant || $applicant->account_status !== 'approved') {
            return redirect()
                ->route('applicant.account-status');
        }

        return $next($request);
    }
}