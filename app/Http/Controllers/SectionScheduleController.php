<?php

namespace App\Http\Controllers;

use App\Models\Section;
use App\Models\SectionSchedule;
use Illuminate\Http\Request;

class SectionScheduleController extends Controller
{
    public function index()
    {
        $schedules = SectionSchedule::with('section')->get();
        $sectionsWithoutScheduleCount = Section::doesntHave('schedules')->count();

        return view('section_schedule.index', compact('schedules', 'sectionsWithoutScheduleCount'));
    }

    public function create()
    {
        $sections = Section::all();
        return view('section_schedule.create', compact('sections'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'section_id' => 'required|exists:sections,id',
            'day_of_week' => 'required|integer|min:1|max:7',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        SectionSchedule::create($validated);
        return redirect()->route('section-schedule.index')->with('success', 'Расписание успешно добавлено');
    }

    public function edit(SectionSchedule $sectionSchedule)
    {
        $sections = Section::all();
        return view('section_schedule.edit', compact('sectionSchedule', 'sections'));
    }

    public function update(Request $request, SectionSchedule $sectionSchedule)
    {
        $validated = $request->validate([
            'section_id' => 'required|exists:sections,id',
            'day_of_week' => 'required|integer|min:1|max:7',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
        ]);

        $sectionSchedule->update($validated);
        return redirect()->route('section-schedule.index')->with('success', 'Расписание успешно обновлено');
    }

    public function destroy(SectionSchedule $sectionSchedule)
    {
        $sectionSchedule->delete();
        return redirect()->route('section-schedule.index')->with('success', 'Расписание успешно удалено');
    }

    public function sectionsWithoutSchedule()
    {
        // Получаем секции, у которых нет расписания
        $sectionsWithoutSchedule = Section::doesntHave('schedules')->get();

        return view('section_schedule.missing', compact('sectionsWithoutSchedule'));
    }
}
