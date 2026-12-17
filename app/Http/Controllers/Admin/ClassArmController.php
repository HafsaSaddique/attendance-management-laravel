<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassArm;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClassArmController extends Controller
{
    public function index()
    {
        return $this->page();
    }

    /** One page = the form (create or edit) + the list. */
    private function page(?ClassArm $editing = null)
    {
        return view('admin.class-arms', [
            'classes' => SchoolClass::orderBy('class_name')->get(),
            'arms' => ClassArm::with('schoolClass')->orderBy('class_id')->orderBy('class_arm_name')->get(),
            'editing' => $editing,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        ClassArm::create($data + ['is_assigned' => false]);

        return redirect()->route('admin.class-arms.index')->with('success', 'Created Successfully!');
    }

    public function edit(ClassArm $classArm)
    {
        return $this->page($classArm);
    }

    public function update(Request $request, ClassArm $classArm)
    {
        $data = $this->validated($request, $classArm);

        if ($data['class_id'] != $classArm->class_id && ($classArm->teacher()->exists() || $classArm->students()->exists())) {
            return back()->with('error', 'Cannot move this arm to another class: it has a teacher or students.');
        }

        $classArm->update($data);

        return redirect()->route('admin.class-arms.index')->with('success', 'Updated Successfully!');
    }

    public function destroy(ClassArm $classArm)
    {
        if ($classArm->teacher()->exists() || $classArm->students()->exists()) {
            return back()->with('error', 'Cannot delete this class arm: it still has a teacher or students.');
        }

        $classArm->delete();

        return redirect()->route('admin.class-arms.index')->with('success', 'Deleted Successfully!');
    }

    /**
     * AJAX: arms of one class, for the "Class Arm" dropdown.
     * ?unassigned=1 returns only arms that have no class teacher yet
     * (?keep=ID also keeps that arm, so the teacher being edited still sees their own arm).
     */
    public function forClass(Request $request, SchoolClass $schoolClass)
    {
        $arms = $schoolClass->arms()
            ->when($request->boolean('unassigned'), fn ($q) => $q->where(
                fn ($q) => $q->where('is_assigned', false)->orWhere('id', $request->integer('keep'))
            ))
            ->orderBy('class_arm_name')
            ->get(['id', 'class_arm_name']);

        return response()->json($arms);
    }

    private function validated(Request $request, ?ClassArm $classArm = null): array
    {
        return $request->validate([
            'class_id' => 'required|exists:classes,id',
            'class_arm_name' => [
                'required', 'string', 'max:255',
                Rule::unique('class_arms')->where('class_id', $request->input('class_id'))->ignore($classArm),
            ],
        ], ['class_arm_name.unique' => 'This Class Arm Already Exists!']);
    }
}
