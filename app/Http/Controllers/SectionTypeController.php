<?php

namespace App\Http\Controllers;

use App\Models\SectionType;
use Illuminate\Http\Request;

class SectionTypeController extends Controller
{
    // Отображение списка типов секций
    public function index()
    {
        $sectionTypes = SectionType::all();
        return view('section_types.index', compact('sectionTypes'));
    }

    // Форма создания нового типа секции
    public function create()
    {
        return view('section_types.create');
    }

    // Сохранение нового типа секции
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        SectionType::create($validatedData);
        return redirect()->route('section_types.index')->with('success', 'Тип секции создан успешно.');
    }

    // Форма редактирования типа секции
    public function edit(SectionType $sectionType)
    {
        return view('section_types.edit', compact('sectionType'));
    }

    // Обновление типа секции
    public function update(Request $request, SectionType $sectionType)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $sectionType->update($validatedData);
        return redirect()->route('section_types.index')->with('success', 'Тип секции обновлен успешно.');
    }

    // Удаление типа секции
    public function destroy(SectionType $sectionType)
    {
        $sectionType->delete();
        return redirect()->route('section_types.index')->with('success', 'Тип секции удален.');
    }
}
