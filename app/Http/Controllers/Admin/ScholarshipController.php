<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScholarshipController extends Controller
{
    public function index()
    {
        $scholarships = Scholarship::with('creator')
            ->latest()
            ->paginate(10);

        return view('admin.scholarships.index', compact('scholarships'));
    }

    public function create()
    {
        return view('admin.scholarships.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'periode' => 'required|string|max:50',
            'description' => 'nullable|string',
            'opens_at' => 'required|date',
            'closes_at' => 'required|date|after:opens_at',
            'fee_amount' => 'required|numeric|min:0',
        ]);

        $validated['created_by'] = Auth::id();

        Scholarship::create($validated);

        return redirect()
            ->route('admin.scholarships.index')
            ->with('success', 'Beasiswa berhasil ditambahkan.');
    }

    public function show($id)
    {
        $scholarship = Scholarship::with('creator', 'applications')
            ->findOrFail($id);

        return view('admin.scholarships.show', compact('scholarship'));
    }

    public function edit($id)
    {
        $scholarship = Scholarship::findOrFail($id);

        return view('admin.scholarships.edit', compact('scholarship'));
    }

    public function update(Request $request, $id)
    {
        $scholarship = Scholarship::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'periode' => 'required|string|max:50',
            'description' => 'nullable|string',
            'opens_at' => 'required|date',
            'closes_at' => 'required|date|after:opens_at',
            'fee_amount' => 'required|numeric|min:0',
        ]);

        $scholarship->update($validated);

        return redirect()
            ->route('admin.scholarships.index')
            ->with('success', 'Beasiswa berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $scholarship = Scholarship::findOrFail($id);

        $scholarship->delete();

        return redirect()
            ->route('admin.scholarships.index')
            ->with('success', 'Beasiswa berhasil dihapus.');
    }
}
