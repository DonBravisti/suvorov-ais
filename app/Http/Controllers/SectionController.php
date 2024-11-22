<?php

namespace App\Http\Controllers;

use App\Models\Section;
use App\Models\SectionType;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    public function index()
    {
        $sections = Section::with('sectionType')->get();
        return view('sections.index', compact('sections'));
    }

    public function create()
    {
        $sectionTypes = SectionType::all();
        return view('sections.create', compact('sectionTypes'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'section_type_id' => 'required|exists:section_types,id',
        ]);

        Section::create($validatedData);
        return redirect()->route('sections.index')->with('success', 'Секция создана успешно.');
    }

    public function show(Section $section)
    {
        $students = $section->students()
            ->with('class')
            ->orderBy('surname')
            ->get();

        return view('sections.show', compact('section', 'students'));
    }


    public function edit(Section $section)
    {
        $sectionTypes = SectionType::all();
        return view('sections.edit', compact('section', 'sectionTypes'));
    }

    public function update(Request $request, Section $section)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'section_type_id' => 'required|exists:section_types,id',
        ]);

        $section->update($validatedData);
        return redirect()->route('sections.index')->with('success', 'Секция обновлена успешно.');
    }

    public function destroy($id)
{
    $section = Section::findOrFail($id);
    $section->schedules()->delete();
    $section->students()->detach();

    $section->delete();

    return redirect()->route('sections.index')->with('success', 'Секция успешно удалена');
}

}
