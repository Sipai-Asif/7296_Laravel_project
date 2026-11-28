<?php

namespace App\Http\Controllers;

use App\Models\BonafideCertificate;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BonafideController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $certificates = BonafideCertificate::query()
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($q) use ($search) {
                    $q->where('student_name', 'like', "%{$search}%")
                      ->orWhere('enrollment_no', 'like', "%{$search}%")
                      ->orWhere('certificate_no', 'like', "%{$search}%")
                      ->orWhere('course', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('bonafide.index', compact('certificates', 'search'));
    }

    public function create()
    {
        return view('bonafide.create', ['certificate' => new BonafideCertificate()]);
    }

    public function store(Request $request)
    {
        $certificate = BonafideCertificate::create($this->validated($request));

        return redirect()->route('bonafide.show', $certificate)
            ->with('success', 'Bonafide certificate created successfully.');
    }

    public function show(BonafideCertificate $bonafide)
    {
        return view('bonafide.show', ['certificate' => $bonafide]);
    }

    public function edit(BonafideCertificate $bonafide)
    {
        return view('bonafide.edit', ['certificate' => $bonafide]);
    }

    public function update(Request $request, BonafideCertificate $bonafide)
    {
        $bonafide->update($this->validated($request, $bonafide->id));

        return redirect()->route('bonafide.show', $bonafide)
            ->with('success', 'Bonafide certificate updated successfully.');
    }

    public function destroy(BonafideCertificate $bonafide)
    {
        $bonafide->delete();

        return redirect()->route('bonafide.index')
            ->with('success', 'Bonafide certificate deleted successfully.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'student_name'  => ['required', 'string', 'max:255'],
            'father_name'   => ['required', 'string', 'max:255'],
            'enrollment_no' => ['required', 'string', 'max:50',
                Rule::unique('bonafide_certificates', 'enrollment_no')->ignore($ignoreId)],
            'course'        => ['required', 'string', 'max:255'],
            'class_year'    => ['required', 'string', 'max:50'],
            'academic_year' => ['required', 'string', 'max:20'],
            'dob'           => ['required', 'date', 'before:today'],
            'gender'        => ['required', Rule::in(['Male', 'Female', 'Other'])],
            'purpose'       => ['required', 'string', 'max:255'],
            'issue_date'    => ['required', 'date'],
            'conduct'       => ['required', 'string', 'max:100'],
            'remarks'       => ['nullable', 'string', 'max:1000'],
        ]);
    }
}
