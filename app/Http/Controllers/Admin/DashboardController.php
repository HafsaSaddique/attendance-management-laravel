<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\ClassArm;
use App\Models\SchoolClass;
use App\Models\SessionTerm;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Term;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'students' => Student::count(),
            'classes' => SchoolClass::count(),
            'classArms' => ClassArm::count(),
            'attendance' => Attendance::count(),
            'teachers' => Teacher::count(),
            'sessionTerms' => SessionTerm::count(),
            'terms' => Term::count(),
        ]);
    }
}
