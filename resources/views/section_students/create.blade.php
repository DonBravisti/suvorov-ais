@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Запись суворовца на секцию</h2>
        <form action="{{ route('section-students.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="student_id">Суворовец:</label>
                <select name="student_id" id="student_id" class="form-control">
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}">{{ $student->surname }} {{ $student->name }}
                            {{ $student->patronymic }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="section_id">Секция:</label>
                <select name="section_id" id="section_id" class="form-control">
                    @foreach ($sections as $section)
                        <option value="{{ $section->id }}">{{ $section->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Записать</button>
        </form>
    </div>
@endsection
