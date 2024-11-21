<?php

namespace App\Http\Controllers;

use App\Models\ClassModel;
use App\Models\Section;
use Illuminate\Http\Request;

class SectionAnalyticsController extends Controller
{
    public function index(Request $request)
    {
        $sectionId = $request->input('section_id');
        $classId = $request->input('class_id');

        // Запрос для секций
        $query = Section::with(['schedules', 'students']);

        // Применение фильтров
        if ($sectionId) {
            $query->where('id', $sectionId);
        }
        if ($classId) {
            $query->whereHas('students', function ($q) use ($classId) {
                $q->where('class_id', $classId);
            });
        }

        $sections = $query->get();

        $allSections = Section::all();
        $allClasses = ClassModel::all();

        return view('section_analytics.index', compact('sections', 'allSections', 'allClasses'));
    }
}
