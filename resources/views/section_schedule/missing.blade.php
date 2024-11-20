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
                        <th>ID</th>
                        <th>Название</th>
                        <th>Описание</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sectionsWithoutSchedule as $section)
                        <tr>
                            <td>{{ $section->id }}</td>
                            <td>{{ $section->name }}</td>
                            <td>{{ $section->description }}</td>
                            <td>
                                <a href="{{ route('section-schedule.create') }}" class="btn btn-primary btn-sm">Добавить
                                    расписание</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
@endsection
