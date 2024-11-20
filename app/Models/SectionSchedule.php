<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SectionSchedule extends Model
{
    use HasFactory;

    protected $table = 'section_schedule';
    protected $fillable = ['section_id', 'day_of_week', 'start_time', 'end_time'];

    protected static $daysOfWeek = [
        1 => 'Понедельник',
        2 => 'Вторник',
        3 => 'Среда',
        4 => 'Четверг',
        5 => 'Пятница',
        6 => 'Суббота',
        7 => 'Воскресенье',
    ];

    public function getDayOfWeekTextAttribute()
    {
        return self::$daysOfWeek[$this->day_of_week] ?? 'Неизвестно';
    }

    public function section()
    {
        return $this->belongsTo(Section::class);
    }
}
