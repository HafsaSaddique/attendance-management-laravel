<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Student;

class StudentController extends Controller
{
    /** Students of the logged-in teacher's class arm. */
    public function index()
    {
        $teacher = auth('teacher')->user()->load(['schoolClass', 'classArm']);

        return view('teacher.students', [
            'teacher' => $teacher,
            'students' => Student::with(['schoolClass', 'classArm'])
                ->where('class_arm_id', $teacher->class_arm_id)
                ->orderBy('first_name')->get(),
        ]);
    }
}
