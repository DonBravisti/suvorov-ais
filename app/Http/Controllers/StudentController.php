<?php

// app/Http/Controllers/StudentController.php
namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\ClassModel;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    public function index()
    {
        // Получаем список всех суворовцев
        $students = Student::with('class')->get();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        // Получаем список классов для выбора при создании нового суворовца
        $classes = ClassModel::all();
        return view('students.create', compact('classes'));
    }

    public function store(Request $request)
    {
        // Валидация входящих данных
        $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'patronymic' => 'nullable|string|max:255',
            'class_id' => 'required|exists:classes,id',
        ]);

        // Создание нового суворовца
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
        // Валидация данных
        $request->validate([
            'name' => 'required|string|max:255',
            'surname' => 'required|string|max:255',
            'patronymic' => 'nullable|string|max:255',
            'class_id' => 'required|exists:classes,id',
        ]);

        // Обновление данных суворовца
        $student = Student::findOrFail($id);
        $student->update($request->all());

        return redirect()->route('students.index')->with('success', 'Данные суворовца обновлены.');
    }

    public function destroy($id)
    {
        // Удаление суворовца
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Суворовец удален.');
    }
}
