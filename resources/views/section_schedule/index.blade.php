@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Расписание секций</h2>

        <!-- Уведомление о секциях без расписания -->
        @if ($sectionsWithoutScheduleCount > 0)
            <div class="alert alert-warning">
                Есть секции без расписания!
                <a href="{{ route('section-schedule.missing') }}" class="alert-link">Посмотреть</a>
            </div>
        @endif

        <a href="{{ route('section-schedule.create') }}" class="btn btn-primary">Добавить расписание</a>
        <table class="table table-striped mt-3">
            <thead>
                <tr>
                    <th>№</th>
                    <th>Секция</th>
                    <th>День недели</th>
                    <th>Время начала</th>
                    <th>Время окончания</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($schedules as $index => $schedule)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $schedule->section->name }}</td>
                        <td>{{ $schedule->day_of_week_text }}</td>
                        <td>{{ $schedule->start_time }}</td>
                        <td>{{ $schedule->end_time }}</td>
                        <td>
                            <a href="{{ route('section-schedule.edit', $schedule->id) }}"
                                class="btn btn-warning btn-sm">Редактировать</a>
                            <form action="{{ route('section-schedule.destroy', $schedule->id) }}" method="POST"
                                class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Вы уверены?')">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
