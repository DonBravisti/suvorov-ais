<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Section extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'section_type_id'
    ];

    public function sectionType()
    {
        return $this->belongsTo(SectionType::class);
    }

    public function schedules()
    {
        return $this->hasMany(SectionSchedule::class);
    }

    public function students()
    {
        return $this->belongsToMany(Student::class, 'section_student');
    }
}
