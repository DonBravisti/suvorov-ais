@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Загруженность суворовца: {{ $student->surname }} {{ $student->name }}</h2>
        <a href="{{ route('students.index') }}" class="btn btn-secondary mb-3">Назад</a>

        <h3>Секции:</h3>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Секция</th>
                    <th>День недели</th>
                    <th>Время</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($groupedSections as $section)
                    <tr>
                        <td rowspan="{{ $section['schedules']->count() + 1 }}">
                            {{ $section['name'] }}
                            <form
                                action="{{ route('section-student.withdraw', ['student' => $student->id, 'section' => $section['id']]) }}"
                                method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <input type="hidden" name="redirect_to" value="{{ url()->current() }}">
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Вы уверены, что хотите выписать суворовца из секции?')">Выписать</button>
                            </form>
                        </td>
                    </tr>
                    @foreach ($section['schedules'] as $day => $daySchedules)
                        <tr>
                            <td>{{ $weekDays[$day] }}</td>
                            <td>
                                @foreach ($daySchedules as $time)
                                    {{ $time['start_time'] }} - {{ $time['end_time'] }}<br>
                                @endforeach
                            </td>
                        </tr>
                    @endforeach
                @endforeach
            </tbody>
        </table>



        <h3>Свободные временные интервалы:</h3>
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>День недели</th>
                    <th>Занятое время</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($weekSchedule as $day => $intervals)
                    <tr>
                        <td>{{ $weekDays[$day] }}</td>
                        <td>
                            @if (empty($intervals))
                                Полностью свободен
                            @else
                                @foreach ($intervals as $interval)
                                    {{ $interval[0] }} - {{ $interval[1] }}<br>
                                @endforeach
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
