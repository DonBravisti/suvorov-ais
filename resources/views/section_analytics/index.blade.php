@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Анализ загруженности секций</h2>

        <!-- Фильтры -->
        <form method="GET" action="{{ route('section-analytics.index') }}">
            <div class="row mb-3">
                <!-- Фильтр по секции -->
                <div class="col">
                    <select name="section_id" class="form-control">
                        <option value="">Выберите секцию</option>
                        @foreach ($allSections as $section)
                            <option value="{{ $section->id }}"
                                {{ request('section_id') == $section->id ? 'selected' : '' }}>
                                {{ $section->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Фильтр по классу -->
                <div class="col">
                    <select name="class_id" class="form-control">
                        <option value="">Выберите класс</option>
                        @foreach ($allClasses as $class)
                            <option value="{{ $class->id }}" {{ request('class_id') == $class->id ? 'selected' : '' }}>
                                {{ $class->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Кнопка применения фильтров -->
                <div class="col">
                    <button type="submit" class="btn btn-primary">Применить фильтры</button>
                </div>
            </div>
        </form>


        <!-- Таблица данных -->
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Секция</th>
                    <th>Количество участников</th>
                    <th>Дни недели</th>
                    <th>Время занятий</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($sections as $section)
                    <tr>
                        <td>{{ $section->name }}</td>
                        <td>{{ $section->students->count() }}</td>
                        <td>
                            @foreach ($section->schedules as $schedule)
                                {{ $schedule->day_of_week_text }}
                            @endforeach
                        </td>
                        <td>
                            @if ($section->schedules->first())
                                {{ $section->schedules->first()->start_time }} -
                                {{ $section->schedules->first()->end_time }}
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Нет данных для отображения</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
