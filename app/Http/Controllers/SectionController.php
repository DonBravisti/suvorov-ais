<?php

namespace App\Http\Controllers;

use App\Models\Section;
use App\Models\SectionType;
use Illuminate\Http\Request;

class SectionController extends Controller
{
    // Отображение списка секций
    public function index()
    {
        $sections = Section::with('sectionType')->get();
        return view('sections.index', compact('sections'));
    }

    // Форма создания новой секции
    public function create()
    {
        $sectionTypes = SectionType::all();
        return view('sections.create', compact('sectionTypes'));
    }

    // Сохранение новой секции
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

    // Отображение конкретной секции
    public function show(Section $section)
    {
        return view('sections.show', compact('section'));
    }

    // Форма редактирования секции
    public function edit(Section $section)
    {
        $sectionTypes = SectionType::all();
        return view('sections.edit', compact('section', 'sectionTypes'));
    }

    // Обновление секции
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

    // Удаление секции
    public function destroy(Section $section)
    {
        $section->delete();
        return redirect()->route('sections.index')->with('success', 'Секция удалена.');
    }
}
