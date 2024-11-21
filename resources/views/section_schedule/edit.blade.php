@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Редактирование расписания секции</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('section-schedule.update', $sectionSchedule->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group mb-3">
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

            <div class="form-group mb-3">
                <label class="form-label">Дни недели:</label>
                <div class="form-check">
                    @foreach ($daysOfWeek as $dayNumber => $dayName)
                        <input class="form-check-input" type="checkbox" name="days_of_week[]" value="{{ $dayNumber }}"
                            id="day_{{ $dayNumber }}"
                            {{ in_array($dayNumber, $sectionSchedule->days_of_week ?? []) ? 'checked' : '' }}>
                        <label class="form-check-label" for="day_{{ $dayNumber }}">{{ $dayName }}</label><br>
                    @endforeach
                </div>
            </div>

            <div class="form-group mb-3">
                <label for="start_time">Время начала:</label>
                <input type="time" name="start_time" id="start_time" class="form-control"
                    value="{{ $sectionSchedule->start_time }}" required>
            </div>

            <div class="form-group mb-3">
                <label for="end_time">Время окончания:</label>
                <input type="time" name="end_time" id="end_time" class="form-control"
                    value="{{ $sectionSchedule->end_time }}" required>
            </div>

            <button type="submit" class="btn btn-primary">Сохранить изменения</button>
        </form>
    </div>
@endsection
