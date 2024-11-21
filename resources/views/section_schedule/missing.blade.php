@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Секции без расписания</h2>

        @if ($sectionsWithoutSchedule->isEmpty())
            <div class="alert alert-success">
                Все секции имеют расписание!
            </div>
        @else
            <table class="table table-striped mt-3">
                <thead>
                    <tr>
                        <th>№</th>
                        <th>Название</th>
                        <th>Описание</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sectionsWithoutSchedule as $index => $section)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $section->name }}</td>
                            <td>{{ $section->description }}</td>
                            <td>
                                <a href="{{ route('section-schedule.create', ['section' => $section->id]) }}"
                                    class="btn btn-primary btn-sm">Добавить расписание</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
