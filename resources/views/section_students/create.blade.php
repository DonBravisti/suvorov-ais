@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Запись суворовца на секцию</h2>

        {{-- Вывод сообщений об успехе --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Вывод сообщений об ошибках --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('section-students.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="student_id">Суворовец:</label>
                <select name="student_id" id="student_id" class="form-control" required>
                    <option value="">Выберите суворовца</option>
                    @foreach ($students as $student)
                        <option value="{{ $student->id }}" {{ old('student_id') == $student->id ? 'selected' : '' }}>
                            {{ $student->surname }} {{ $student->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="section_id">Секция:</label>
                <select name="section_id" id="section_id" class="form-control" required>
                    <option value="">Выберите секцию</option>
                    @foreach ($sections as $section)
                        <option value="{{ $section->id }}" {{ old('section_id') == $section->id ? 'selected' : '' }}>
                            {{ $section->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Записать</button>
        </form>
    </div>
@endsection
