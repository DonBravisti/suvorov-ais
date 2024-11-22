<?php

namespace App\Http\Controllers;

use App\Models\Section;
use App\Models\Student;
use App\Models\SectionSchedule;
use App\Models\SectionStudent;
use Illuminate\Http\Request;

class SectionStudentController extends Controller
{
    public function create()
    {
        $sections = Section::has('schedules')->get();
        $students = Student::all();
        return view('section_students.create', compact('sections', 'students'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,id',
            'section_id' => 'required|exists:sections,id',
        ]);

        // Получаем выбранную секцию и её расписание
        $section = Section::findOrFail($request->section_id);
        $studentId = $request->student_id;

        // Проверяем расписание для исключения пересечений
        $conflict = $this->checkScheduleConflict($studentId, $section->id);
        if ($conflict) {
            return redirect()->back()
                ->withInput() // Сохраняем введённые данные
                ->withErrors(['message' => 'Пересечение по времени с другой секцией. Проверьте расписание и попробуйте снова.']);
        }

        // Если пересечений нет, создаем запись
        SectionStudent::create([
            'student_id' => $studentId,
            'section_id' => $section->id,
        ]);

        return redirect()->route('section-students.create')
            ->with('success', 'Суворовец успешно записан на секцию.');
    }


    private function checkScheduleConflict($studentId, $sectionId)
    {
        // Получаем расписание выбранной секции
        $newSectionSchedule = SectionSchedule::where('section_id', $sectionId)->get();

        // Получаем расписание всех секций, на которые записан суворовец
        $existingSchedules = SectionSchedule::whereIn('section_id', function ($query) use ($studentId) {
            $query->select('section_id')
                ->from('section_student')
                ->where('student_id', $studentId);
        })->get();

        // Проверяем пересечения по времени
        foreach ($newSectionSchedule as $newSlot) {
            foreach ($existingSchedules as $existingSlot) {
                if (
                    $newSlot->day_of_week == $existingSlot->day_of_week &&
                    (
                        ($newSlot->start_time >= $existingSlot->start_time && $newSlot->start_time < $existingSlot->end_time) ||
                        ($newSlot->end_time > $existingSlot->start_time && $newSlot->end_time <= $existingSlot->end_time) ||
                        ($newSlot->start_time <= $existingSlot->start_time && $newSlot->end_time >= $existingSlot->end_time)
                    )
                ) {
                    return true;
                }
            }
        }
        return false;
    }

    public function withdraw(Request $request, $sectionId, $studentId)
    {
        $student = Student::findOrFail($studentId);
        $student->sections()->detach($sectionId);

        $redirectRoute = $request->input('redirect_to', route('sections.show', $sectionId));

        return redirect($redirectRoute)
            ->with('success', 'Суворовец успешно выписан из секции.');
    }
}
