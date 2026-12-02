<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use App\Services\AdminTableSearch;
use App\Services\CoverImages;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ScholarshipController extends Controller
{
    public function __construct(private readonly CoverImages $covers) {}

    public function index(AdminTableSearch $search)
    {
        $scholarships = $search->paginate(
            Scholarship::with('creator'),
            fn (Builder $matches) => $search->whereText($matches, 'name', 'periode', 'description'),
        );

        return view('admin.scholarships.index', compact('scholarships', 'search'));
    }

    public function create()
    {
        return view('admin.scholarships.create');
    }

    public function store(Request $request)
    {
        $validated = $this->validateScholarship($request);
        $validated['created_by'] = $request->user()->id;
        $this->covers->save(new Scholarship, $validated, Scholarship::COVER_DIRECTORY);

        return redirect()->route('admin.scholarships.index')
            ->with('success', 'Beasiswa berhasil ditambahkan.');
    }

    public function show(Scholarship $scholarship)
    {
        $scholarship->load('creator')->loadCount('applications');

        return view('admin.scholarships.show', compact('scholarship'));
    }

    public function edit(Scholarship $scholarship)
    {
        return view('admin.scholarships.edit', compact('scholarship'));
    }

    public function update(Request $request, Scholarship $scholarship)
    {
        $this->covers->save($scholarship, $this->validateScholarship($request), Scholarship::COVER_DIRECTORY);

        return redirect()->route('admin.scholarships.index')
            ->with('success', 'Beasiswa berhasil diperbarui.');
    }

    public function destroy(Scholarship $scholarship)
    {
        $imagePath = DB::transaction(function () use ($scholarship) {
            $record = Scholarship::lockForUpdate()->findOrFail($scholarship->id);

            if ($record->applications()->exists()) {
                return false;
            }

            return $record->delete() ? $record->image_path : false;
        });

        if ($imagePath === false) {
            return back()->with('error', 'Beasiswa dengan pengajuan terdaftar tidak dapat dihapus.');
        }

        $this->covers->forget($imagePath);

        return redirect()->route('admin.scholarships.index')
            ->with('success', 'Beasiswa berhasil dihapus.');
    }

    private function validateScholarship(Request $request): array
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'periode' => 'required|string|max:50',
            'description' => 'nullable|string|max:16000',
            'opens_at' => 'required|date',
            'closes_at' => 'required|date',
            'fee_amount' => 'required|numeric|decimal:0,2|min:0|max:9999999999.99',
        ] + CoverImages::RULES, CoverImages::MESSAGES);

        $displayTimezone = config('app.display_timezone');
        $opensAt = Date::parse($validated['opens_at'], $displayTimezone);
        $closesAt = Date::parse($validated['closes_at'], $displayTimezone);

        if ($closesAt->lessThanOrEqualTo($opensAt)) {
            throw ValidationException::withMessages([
                'closes_at' => 'Waktu pendaftaran ditutup harus setelah waktu pendaftaran dibuka.',
            ]);
        }

        $storageTimezone = config('app.timezone');
        $validated['opens_at'] = $opensAt->setTimezone($storageTimezone);
        $validated['closes_at'] = $closesAt->setTimezone($storageTimezone);

        return $validated;
    }
}
