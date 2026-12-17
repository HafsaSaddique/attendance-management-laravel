<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Attendance;
use App\Models\ClassArm;
use App\Models\SchoolClass;
use App\Models\SessionTerm;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Term;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

/**
 * Demo data (the same classes, teachers and students as the original project).
 *
 * Logins:
 *   Admin   -> admin@mail.com / Password@123
 *   Teacher -> jwood@mail.com / pass123   (every teacher's password is pass123)
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'first_name' => 'Admin',
            'last_name' => 'Hafsa',
            'email' => 'admin@mail.com',
            'password' => 'Password@123',
        ]);

        // Terms
        $terms = collect(['First', 'Second', 'Third'])
            ->mapWithKeys(fn ($name) => [$name => Term::create(['term_name' => $name])]);

        // Session & term (first one is active)
        $activeSession = SessionTerm::create(['session_name' => '2019/2020', 'term_id' => $terms['First']->id, 'is_active' => true]);
        SessionTerm::create(['session_name' => '2019/2020', 'term_id' => $terms['Second']->id, 'is_active' => false]);

        // Classes and their arms
        $structure = ['Seven' => ['S1', 'S2'], 'Eight' => ['E1'], 'Nine' => ['N1']];
        $arms = [];
        foreach ($structure as $className => $armNames) {
            $class = SchoolClass::create(['class_name' => $className]);
            foreach ($armNames as $armName) {
                $arms[$armName] = ClassArm::create(['class_id' => $class->id, 'class_arm_name' => $armName, 'is_assigned' => true]);
            }
        }

        // Class teachers (one per arm)
        $teachers = [
            ['Will', 'Williams', 'teacher@mail.com', '09089898999', 'S1'],
            ['Demola', 'Ade', 'kumolu@gmail.com', '09672002882', 'S2'],
            ['Ryan', 'McQuie', 'ryan@mail.com', '7014560000', 'E1'],
            ['Hafsa', 'Saddique', 'jwood@mail.com', '0100000030', 'N1'],
        ];
        foreach ($teachers as [$first, $last, $email, $phone, $arm]) {
            Teacher::create([
                'first_name' => $first,
                'last_name' => $last,
                'email' => $email,
                'password' => Teacher::DEFAULT_PASSWORD,
                'phone_no' => $phone,
                'class_id' => $arms[$arm]->class_id,
                'class_arm_id' => $arms[$arm]->id,
            ]);
        }

        // Students
        $students = [
            ['Thomas', 'Griswold', null, 'AMS005', 'S1'],
            ['Samuel', 'Rosella', null, 'AMS007', 'S1'],
            ['Milagros', 'Lawson', null, 'AMS011', 'S1'],
            ['Luis', 'Ayo', null, 'AMS012', 'S2'],
            ['Sandra', 'Salgado', null, 'AMS015', 'S2'],
            ['Smith', 'Mack', 'Mack', 'AMS017', 'S2'],
            ['Juliana', 'Debiie', null, 'AMS019', 'E1'],
            ['Richard', 'Grimmer', null, 'AMS021', 'E1'],
            ['Jon', 'Boller', null, 'AMS110', 'N1'],
            ['Aida', 'Hawley', null, 'AMS133', 'N1'],
            ['Miguel', 'Bush', null, 'AMS135', 'N1'],
            ['Sergio', 'Hammons', null, 'AMS144', 'N1'],
            ['Lyn', 'Rogers', null, 'AMS148', 'N1'],
            ['James', 'Dominick', null, 'AMS151', 'N1'],
            ['Ethel', 'Quin', null, 'AMS159', 'N1'],
            ['Roland', 'Estrada', null, 'AMS161', 'N1'],
        ];
        foreach ($students as [$first, $last, $other, $admission, $arm]) {
            Student::create([
                'first_name' => $first,
                'last_name' => $last,
                'other_name' => $other,
                'admission_number' => $admission,
                'class_id' => $arms[$arm]->class_id,
                'class_arm_id' => $arms[$arm]->id,
            ]);
        }

        // Sample attendance for the last 5 school days, so the report pages have data to show
        $day = Carbon::yesterday();
        $daysAdded = 0;
        while ($daysAdded < 5) {
            if (! $day->isWeekend()) {
                foreach (Student::all() as $i => $student) {
                    Attendance::create([
                        'student_id' => $student->id,
                        'class_id' => $student->class_id,
                        'class_arm_id' => $student->class_arm_id,
                        'session_term_id' => $activeSession->id,
                        'status' => ($i + $daysAdded) % 4 !== 0, // roughly 3 out of 4 present
                        'date_taken' => $day->toDateString(),
                    ]);
                }
                $daysAdded++;
            }
            $day = $day->copy()->subDay();
        }
    }
}
