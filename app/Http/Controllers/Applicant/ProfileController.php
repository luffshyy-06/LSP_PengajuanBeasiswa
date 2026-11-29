<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    public function index()
    {
        $applicant = Auth::user()->applicant;

        return view('applicant.profile.index', compact('applicant'));
    }

    public function edit()
    {
        $applicant = Auth::user()->applicant;

        return view('applicant.profile.edit', compact('applicant'));
    }

    public function update(Request $request)
    {
        $applicant = Auth::user()->applicant;

        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'gender' => 'required|in:male,female',
            'nik_nisn' => [
                'required',
                'string',
                'max:255',
                Rule::unique('applicants', 'nik_nisn')
                    ->ignore($applicant->id),
            ],
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:16000',
        ]);

        $applicant->update($validated);

        return redirect()
            ->route('applicant.profile.index')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}
