<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A class such as "Seven" or "Eight". Named SchoolClass because "Class" is a reserved word in PHP. */
class SchoolClass extends Model
{
    protected $table = 'classes';

    protected $fillable = ['class_name'];

    public function arms(): HasMany
    {
        return $this->hasMany(ClassArm::class, 'class_id');
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'class_id');
    }

    public function teachers(): HasMany
    {
        return $this->hasMany(Teacher::class, 'class_id');
    }
}
