<?php

namespace App\Http\Controllers\Teacher;

use App\Http\Controllers\Controller;
use App\Models\Attendance;
use App\Models\SessionTerm;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AttendanceController extends Controller
{
    /** Take today's attendance: a list of the class's students with a "present" checkbox each. */
    public function create()
    {
        $teacher = $this->teacher();
        $today = now()->toDateString();

        return view('teacher.attendance.take', [
            'teacher' => $teacher,
            'today' => $today,
            'activeSession' => SessionTerm::active()->with('term')->first(),
            'students' => $this->classStudents(),
            // attendance already saved today, keyed by student id (so the checkboxes keep their state)
            'taken' => Attendance::where('class_arm_id', $teacher->class_arm_id)
                ->whereDate('date_taken', $today)
                ->pluck('status', 'student_id'),
        ]);
    }

    public function store(Request $request)
    {
        $teacher = $this->teacher();
        $students = $this->classStudents();

        $data = $request->validate([
            'present' => 'array',
            'present.*' => ['integer', Rule::in($students->pluck('id'))],
        ]);

        $activeSession = SessionTerm::active()->first();
        if (! $activeSession) {
            return back()->with('error', 'No active Session and Term. Ask the administrator to activate one first.');
        }

        $today = now()->toDateString();
        $present = collect($data['present'] ?? [])->map(fn ($id) => (int) $id);
        $alreadyTaken = Attendance::where('class_arm_id', $teacher->class_arm_id)->whereDate('date_taken', $today)->exists();

        DB::transaction(function () use ($students, $present, $teacher, $activeSession, $today) {
            foreach ($students as $student) {
                Attendance::updateOrCreate(
                    ['student_id' => $student->id, 'date_taken' => $today],
                    [
                        'class_id' => $teacher->class_id,
                        'class_arm_id' => $teacher->class_arm_id,
                        'session_term_id' => $activeSession->id,
                        'status' => $present->contains($student->id),
                    ]
                );
            }
        });

        return redirect()->route('teacher.attendance.create')
            ->with('success', $alreadyTaken ? "Today's attendance updated successfully!" : 'Attendance Taken Successfully!');
    }

    /** Whole class attendance for one date. */
    public function classReport(Request $request)
    {
        $request->validate(['date' => 'nullable|date']);
        $date = $request->query('date');

        return view('teacher.attendance.class', [
            'teacher' => $this->teacher(),
            'date' => $date,
            'records' => $date ? $this->records()->whereDate('date_taken', $date)->get() : collect(),
        ]);
    }

    /** One student's attendance: all, on a single date, or in a date range. */
    public function studentReport(Request $request)
    {
        $students = $this->classStudents();

        $filters = $request->validate([
            'student_id' => ['nullable', Rule::in($students->pluck('id'))],
            'type' => 'nullable|in:all,single,range',
            'date' => 'nullable|required_if:type,single|date',
            'from' => 'nullable|required_if:type,range|date',
            'to' => 'nullable|required_if:type,range|date|after_or_equal:from',
        ]);

        $records = collect();
        if (! empty($filters['student_id']) && ! empty($filters['type'])) {
            $query = $this->records()->where('student_id', $filters['student_id']);

            if ($filters['type'] === 'single') {
                $query->whereDate('date_taken', $filters['date']);
            } elseif ($filters['type'] === 'range') {
                $query->whereDate('date_taken', '>=', $filters['from'])->whereDate('date_taken', '<=', $filters['to']);
            }
            $records = $query->get();
        }

        return view('teacher.attendance.student', [
            'teacher' => $this->teacher(),
            'students' => $students,
            'filters' => $filters,
            'records' => $records,
        ]);
    }

    /** Download a date's class attendance (today by default) as a CSV file that opens in Excel. */
    public function download(Request $request)
    {
        $request->validate(['date' => 'nullable|date']);
        $date = $request->query('date', now()->toDateString());
        $records = $this->records()->whereDate('date_taken', $date)->get();

        return response()->streamDownload(function () use ($records) {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['#', 'First Name', 'Last Name', 'Other Name', 'Admission No', 'Class', 'Class Arm', 'Session', 'Term', 'Status', 'Date']);
            foreach ($records as $i => $r) {
                fputcsv($out, [
                    $i + 1,
                    $r->student->first_name,
                    $r->student->last_name,
                    $r->student->other_name,
                    $r->student->admission_number,
                    $r->schoolClass->class_name,
                    $r->classArm->class_arm_name,
                    $r->sessionTerm->session_name,
                    $r->sessionTerm->term->term_name,
                    $r->status ? 'Present' : 'Absent',
                    $r->date_taken,
                ]);
            }
            fclose($out);
        }, "attendance-{$date}.csv", ['Content-Type' => 'text/csv']);
    }

    private function teacher()
    {
        return auth('teacher')->user()->loadMissing(['schoolClass', 'classArm']);
    }

    private function classStudents()
    {
        return Student::where('class_arm_id', $this->teacher()->class_arm_id)->orderBy('first_name')->get();
    }

    /** Attendance records of the teacher's class arm, with everything the tables show. */
    private function records()
    {
        return Attendance::with(['student', 'schoolClass', 'classArm', 'sessionTerm.term'])
            ->where('class_arm_id', $this->teacher()->class_arm_id)
            ->orderBy('date_taken')
            ->orderBy('student_id');
    }
}
