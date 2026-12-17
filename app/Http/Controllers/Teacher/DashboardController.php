<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\ClassArm;
use App\Models\SchoolClass;
use App\Models\Student;

class DashboardController extends Controller
{
    public function index()
    {
        $teacher = auth('teacher')->user()->load(['schoolClass', 'classArm']);

        return view('teacher.dashboard', [
            'teacher' => $teacher,
            'students' => Student::where('class_arm_id', $teacher->class_arm_id)->count(),
            'classes' => SchoolClass::count(),
            'classArms' => ClassArm::count(),
            'attendance' => Attendance::where('class_arm_id', $teacher->class_arm_id)->count(),
        ]);
    }
}
