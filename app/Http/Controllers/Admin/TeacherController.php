<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassArm;
use App\Models\SchoolClass;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TeacherController extends Controller
{
    public function index()
    {
        return $this->page();
    }

    /** One page = the form (create or edit) + the list. */
    private function page(?Teacher $editing = null)
    {
        return view('admin.teachers', [
            'classes' => SchoolClass::orderBy('class_name')->get(),
            'teachers' => Teacher::with(['schoolClass', 'classArm'])->latest()->get(),
            'editing' => $editing,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($data) {
            Teacher::create($data + ['password' => Teacher::DEFAULT_PASSWORD]);
            ClassArm::whereKey($data['class_arm_id'])->update(['is_assigned' => true]);
        });

        return redirect()->route('admin.teachers.index')
            ->with('success', 'Created Successfully! Default password is '.Teacher::DEFAULT_PASSWORD);
    }

    public function edit(Teacher $teacher)
    {
        return $this->page($teacher);
    }

    public function update(Request $request, Teacher $teacher)
    {
        $data = $this->validated($request, $teacher);

        DB::transaction(function () use ($data, $teacher) {
            if ($data['class_arm_id'] != $teacher->class_arm_id) {
                // free the old arm, take the new one
                ClassArm::whereKey($teacher->class_arm_id)->update(['is_assigned' => false]);
                ClassArm::whereKey($data['class_arm_id'])->update(['is_assigned' => true]);
            }
            $teacher->update($data);
        });

        return redirect()->route('admin.teachers.index')->with('success', 'Updated Successfully!');
    }

    public function destroy(Teacher $teacher)
    {
        DB::transaction(function () use ($teacher) {
            ClassArm::whereKey($teacher->class_arm_id)->update(['is_assigned' => false]);
            $teacher->delete();
        });

        return redirect()->route('admin.teachers.index')->with('success', 'Deleted Successfully!');
    }

    private function validated(Request $request, ?Teacher $teacher = null): array
    {
        return $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => ['required', 'email', 'max:255', Rule::unique('teachers')->ignore($teacher)],
            'phone_no' => 'nullable|string|max:50',
            'class_id' => 'required|exists:classes,id',
            'class_arm_id' => [
                'required',
                // the arm must belong to the chosen class and must not already have another teacher
                Rule::exists('class_arms', 'id')->where('class_id', $request->input('class_id')),
                Rule::unique('teachers', 'class_arm_id')->ignore($teacher),
            ],
        ], [
            'email.unique' => 'This Email Address Already Exists!',
            'class_arm_id.unique' => 'This class arm already has a class teacher.',
            'class_arm_id.exists' => 'Please choose a class arm of the selected class.',
        ]);
    }
}
