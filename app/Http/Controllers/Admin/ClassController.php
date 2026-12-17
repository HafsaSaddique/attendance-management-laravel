<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClassController extends Controller
{
    public function index()
    {
        return $this->page();
    }

    /** One page = the form (create or edit) + the list. */
    private function page(?SchoolClass $editing = null)
    {
        return view('admin.classes', [
            'classes' => SchoolClass::orderBy('class_name')->get(),
            'editing' => $editing,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'class_name' => 'required|string|max:255|unique:classes,class_name',
        ], ['class_name.unique' => 'This Class Already Exists!']);

        SchoolClass::create($data);

        return redirect()->route('admin.classes.index')->with('success', 'Created Successfully!');
    }

    public function edit(SchoolClass $schoolClass)
    {
        return $this->page($schoolClass);
    }

    public function update(Request $request, SchoolClass $schoolClass)
    {
        $data = $request->validate([
            'class_name' => ['required', 'string', 'max:255', Rule::unique('classes')->ignore($schoolClass)],
        ], ['class_name.unique' => 'This Class Already Exists!']);

        $schoolClass->update($data);

        return redirect()->route('admin.classes.index')->with('success', 'Updated Successfully!');
    }

    public function destroy(SchoolClass $schoolClass)
    {
        if ($schoolClass->arms()->exists() || $schoolClass->students()->exists()) {
            return back()->with('error', 'Cannot delete this class: it still has class arms or students. Remove them first.');
        }

        $schoolClass->delete();

        return redirect()->route('admin.classes.index')->with('success', 'Deleted Successfully!');
    }
}
