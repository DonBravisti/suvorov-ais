@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Добавить расписание</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


        <form action="{{ route('section-schedule.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="section_id" class="form-label">Секция</label>
                <select id="section_id" name="section_id" class="form-select">
                    @foreach ($sections as $section)
                        <option value="{{ $section->id }}" @if (isset($selectedSection) && $selectedSection->id == $section->id) selected @endif>
                            {{ $section->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="form-label">Дни недели</label>
                <div class="form-check">
                    @foreach ($daysOfWeek as $dayNumber => $dayName)
                        <input class="form-check-input" type="checkbox" name="days_of_week[]" value="{{ $dayNumber }}"
                            id="day_{{ $dayNumber }}">
                        <label class="form-check-label" for="day_{{ $dayNumber }}">{{ $dayName }}</label> <br>
                    @endforeach
                </div>
            </div>
            <div class="mb-3">
                <label for="start_time" class="form-label">Время начала</label>
                <input type="time" id="start_time" name="start_time" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="end_time" class="form-label">Время окончания</label>
                <input type="time" id="end_time" name="end_time" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Добавить</button>
        </form>
    </div>
@endsection
