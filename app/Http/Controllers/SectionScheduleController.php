<?php

namespace App\Http\Controllers;

use App\Models\Section;
use App\Models\SectionSchedule;
use Illuminate\Http\Request;

class SectionScheduleController extends Controller
{
    public function index()
    {
        $sectionsWithSchedules = Section::whereHas('schedules')->with('schedules')->get();

        // Преобразуем данные: группируем расписание по секциям
        $schedules = $sectionsWithSchedules->map(function ($section) {
            $daysOfWeek = $section->schedules->pluck('day_of_week_text')->join(', ');
            return [
                'id' => $section->schedules->first()->id,
                'name' => $section->name,
                'days_of_week' => $daysOfWeek,
                'start_time' => $section->schedules->first()->start_time ?? null,
                'end_time' => $section->schedules->first()->end_time ?? null,
            ];
        });

        $sectionsWithoutScheduleCount = Section::doesntHave('schedules')->count();

        return view(
            'section_schedule.index',
            compact('schedules', 'sectionsWithoutScheduleCount')
        );
    }


    public function create(Section $section = null)
    {
        $sections = Section::all();
        $daysOfWeek = SectionSchedule::getDaysOfWeek();
        array_pop($daysOfWeek);
        $selectedSection = $section;

        return view('section_schedule.create', compact('sections', 'daysOfWeek', 'selectedSection'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'section_id' => 'required|exists:sections,id',
            'days_of_week' => 'required|array|min:1',
            'days_of_week.*' => 'integer|between:1,7',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        $sectionId = $request->section_id;
        $startTime = $request->start_time;
        $endTime = $request->end_time;

        foreach ($request->days_of_week as $day) {
            SectionSchedule::create([
                'section_id' => $sectionId,
                'day_of_week' => $day,
                'start_time' => $startTime,
                'end_time' => $endTime,
            ]);
        }

        return redirect()->route('section-schedule.index')->with('success', 'Расписание успешно добавлено.');
    }


    public function edit(SectionSchedule $sectionSchedule)
    {
        $sections = Section::all();
        $daysOfWeek = SectionSchedule::getDaysOfWeek();
        array_pop($daysOfWeek);

        return view('section_schedule.edit', compact('sectionSchedule', 'sections', 'daysOfWeek'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'section_id' => 'required|exists:sections,id',
            'days_of_week' => 'required|array',
            'days_of_week.*' => 'integer|between:1,7',
            'start_time' => 'required|',
            'end_time' => 'required|after:start_time',
        ]);

        // Удаляем старое расписание и создаем новое для указанных дней недели
        SectionSchedule::where('id', $id)->delete();

        foreach ($request->days_of_week as $day) {
            SectionSchedule::create([
                'section_id' => $request->section_id,
                'day_of_week' => $day,
                'start_time' => $request->start_time,
                'end_time' => $request->end_time,
            ]);
        }

        return redirect()->route('section-schedule.index')
            ->with('success', 'Расписание секции успешно обновлено.');
    }


    public function destroy($id)
    {
        $schedule = SectionSchedule::findOrFail($id);
        // Удаляем все расписания для этой секции
        SectionSchedule::where('section_id', $schedule->section_id)->delete();

        return redirect()->route('section-schedule.index')->with('success', 'Все расписания секции успешно удалены.');
    }

    public function sectionsWithoutSchedule()
    {
        // Получаем секции, у которых нет расписания
        $sectionsWithoutSchedule = Section::doesntHave('schedules')->get();

        return view('section_schedule.missing', compact('sectionsWithoutSchedule'));
    }
}
