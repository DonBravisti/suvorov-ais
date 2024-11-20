@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Редактирование расписания секции</h2>
        <form action="{{ route('section-schedule.update', $sectionSchedule->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="section_id">Секция:</label>
                <select name="section_id" id="section_id" class="form-control" required>
                    @foreach ($sections as $section)
                        <option value="{{ $section->id }}"
                            {{ $sectionSchedule->section_id == $section->id ? 'selected' : '' }}>
                            {{ $section->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="day_of_week">День недели:</label>
                <input type="number" name="day_of_week" id="day_of_week" class="form-control" min="1" max="7"
                    value="{{ $sectionSchedule->day_of_week }}" required>
            </div>

            <div class="form-group">
                <label for="start_time">Время начала:</label>
                <input type="time" name="start_time" id="start_time" class="form-control"
                    value="{{ $sectionSchedule->start_time }}" required>
            </div>

            <div class="form-group">
                <label for="end_time">Время окончания:</label>
                <input type="time" name="end_time" id="end_time" class="form-control"
                    value="{{ $sectionSchedule->end_time }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Сохранить изменения</button>
        </form>
    </div>
@endsection
