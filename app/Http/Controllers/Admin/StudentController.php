<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        return $this->page();
    }

    /** One page = the form (create or edit) + the list. */
    private function page(?Student $editing = null)
    {
        return view('admin.students', [
            'classes' => SchoolClass::orderBy('class_name')->get(),
            'students' => Student::with(['schoolClass', 'classArm'])->latest()->get(),
            'editing' => $editing,
        ]);
    }

    public function store(Request $request)
    {
        Student::create($this->validated($request));

        return redirect()->route('admin.students.index')->with('success', 'Created Successfully!');
    }

    public function edit(Student $student)
    {
        return $this->page($student);
    }

    public function update(Request $request, Student $student)
    {
        $student->update($this->validated($request, $student));

        return redirect()->route('admin.students.index')->with('success', 'Updated Successfully!');
    }

    public function destroy(Student $student)
    {
        $student->delete(); // their attendance records are deleted too (cascade)

        return redirect()->route('admin.students.index')->with('success', 'Deleted Successfully!');
    }

    private function validated(Request $request, ?Student $student = null): array
    {
        return $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'other_name' => 'nullable|string|max:255',
            'admission_number' => ['required', 'string', 'max:255', Rule::unique('students')->ignore($student)],
            'class_id' => 'required|exists:classes,id',
            'class_arm_id' => ['required', Rule::exists('class_arms', 'id')->where('class_id', $request->input('class_id'))],
        ], [
            'admission_number.unique' => 'This Admission Number Already Exists!',
            'class_arm_id.exists' => 'Please choose a class arm of the selected class.',
        ]);
    }
}
