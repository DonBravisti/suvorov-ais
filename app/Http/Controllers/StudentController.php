<?php

// app/Http/Controllers/StudentController.php
namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ClassModel;
use App\Models\SectionSchedule;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $query = Student::query();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('surname', 'like', "%$search%")
                    ->orWhere('name', 'like', "%$search%")
                    ->orWhere('patronymic', 'like', "%$search%");
            });
        }

        $students = $query->with('class')->get();

        return view('students.index', compact('students', 'search'));
    }


    public function create()
    {
        $classes = ClassModel::all();
        return view('students.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'patronymic' => 'nullable|string|max:255',
            'class_id' => 'required|exists:classes,id',
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')->with('success', 'Суворовец успешно добавлен.');
    }

    public function show($id)
    {
        $student = Student::findOrFail($id);
        return view('students.show', compact('student'));
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        $classes = ClassModel::all();
        return view('students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'patronymic' => 'nullable|string|max:255',
            'class_id' => 'required|exists:classes,id',
        ]);

        $student = Student::findOrFail($id);
        $student->update($request->all());

        return redirect()->route('students.index')->with('success', 'Данные суворовца обновлены.');
    }

    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->sections()->detach();
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Суворовец успешно удален');
    }


    public function load(Student $student)
    {
        $sections = $student->sections()->with('schedules')->get();

        // Группировка расписания по секциям
        $groupedSections = $sections->map(function ($section) {
            $groupedSchedules = $section->schedules
                ->groupBy('day_of_week')
                ->map(function ($daySchedules) {
                    return $daySchedules->map(fn($schedule) => [
                        'start_time' => $schedule->start_time,
                        'end_time' => $schedule->end_time,
                    ]);
                });

            return [
                'id' => $section->id,
                'name' => $section->name,
                'schedules' => $groupedSchedules,
            ];
        });

        $weekDays = SectionSchedule::getDaysOfWeek();
        $weekSchedule = $this->analyzeStudentSchedule($sections);

        return view('students.load', compact('student', 'groupedSections', 'weekSchedule', 'weekDays'));
    }

    private function analyzeStudentSchedule($sections)
    {
        $weekSchedule = [
            1 => [],
            2 => [],
            3 => [],
            4 => [],
            5 => [],
            6 => [],
            7 => []
        ];

        foreach ($sections as $section) {
            foreach ($section->schedules as $schedule) {
                $day = $schedule->day_of_week;
                $weekSchedule[$day][] = [$schedule->start_time, $schedule->end_time];
            }
        }

        return $weekSchedule;
    }
}
