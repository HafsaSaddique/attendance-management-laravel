<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attendance extends Model
{
    protected $fillable = ['student_id', 'class_id', 'class_arm_id', 'session_term_id', 'status', 'date_taken'];

    protected function casts(): array
    {
        // date_taken is kept as a plain 'Y-m-d' string
        return ['status' => 'boolean'];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function classArm(): BelongsTo
    {
        return $this->belongsTo(ClassArm::class);
    }

    public function sessionTerm(): BelongsTo
    {
        return $this->belongsTo(SessionTerm::class);
    }
}
