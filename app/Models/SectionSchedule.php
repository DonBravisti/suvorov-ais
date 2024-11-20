<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SectionSchedule extends Model
{
    use HasFactory;

    protected $table = 'section_schedule';
    protected $fillable = ['section_id', 'day_of_week', 'start_time', 'end_time'];

    public function section()
    {
        return $this->belongsTo(Section::class);
    }
}
