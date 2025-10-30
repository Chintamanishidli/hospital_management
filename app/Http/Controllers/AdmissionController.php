<?php

namespace App\Http\Controllers;

use App\Models\Admission;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Department;
use App\Http\Requests\AdmissionRequest;

class AdmissionController extends Controller
{
    public function index()
    {
        $admissions = Admission::with(['patient', 'doctor', 'department'])->paginate(10);
        return view('admissions.index', compact('admissions'));
    }

    public function create()
    {
        $patients = Patient::all();
        $doctors = Doctor::all();
        $departments = Department::all();
        return view('admissions.create', compact('patients', 'doctors', 'departments'));
    }

    public function store(AdmissionRequest $request)
    {
        Admission::create($request->validated());
        return redirect()->route('admissions.index')->with('success', 'Admission created.');
    }

    public function show(Admission $admission)
    {
        $admission->load(['patient', 'doctor', 'department', 'prescriptions.items']);
        return view('admissions.show', compact('admission'));
    }

    public function edit(Admission $admission)
    {
        $patients = Patient::all();
        $doctors = Doctor::all();
        $departments = Department::all();
        return view('admissions.edit', compact('admission', 'patients', 'doctors', 'departments'));
    }

    public function update(AdmissionRequest $request, Admission $admission)
    {
        $admission->update($request->validated());
        return redirect()->route('admissions.index')->with('success', 'Admission updated.');
    }

    public function destroy(Admission $admission)
    {
        $admission->delete();
        return redirect()->route('admissions.index')->with('success', 'Admission deleted.');
    }
}
