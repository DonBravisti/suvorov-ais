@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Список суворовцев</h2>
        <a href="{{ route('students.create') }}" class="btn btn-primary mb-3">Добавить суворовца</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form action="{{ route('students.index') }}" method="GET" class="mb-3">
            <div class="input-group">
                <input type="text" name="search" class="form-control" placeholder="Введите имя, фамилию или отчество"
                    value="{{ $search }}">
                <button type="submit" class="btn btn-primary">Поиск</button>
            </div>
        </form>


        <table class="table table-striped">
            <thead>
                <tr>
                    <th>№</th>
                    <th>Фамилия</th>
                    <th>Имя</th>
                    <th>Отчество</th>
                    <th>Класс</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($students as $index => $student)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $student->surname }}</td>
                        <td>{{ $student->name }}</td>
                        <td>{{ $student->patronymic }}</td>
                        <td>{{ $student->class->name }}</td>
                        <td>
                            <a href="{{ route('students.load', $student->id) }}" class="btn btn-info btn-sm">Посмотреть
                                загруженность</a>
                            <a href="{{ route('students.edit', $student->id) }}"
                                class="btn btn-warning btn-sm">Редактировать</a>
                            <form action="{{ route('students.destroy', $student->id) }}" method="POST"
                                style="display:inline-block;">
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
