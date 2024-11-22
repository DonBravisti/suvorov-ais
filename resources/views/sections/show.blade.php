@extends('layouts.app')

@section('title', 'Секция - ' . $section->name)

@section('content')
    <div class="container">
        <h1>{{ $section->name }}</h1>
        <p>Описание: {{ $section->description }}</p>
        <p>Тип: {{ $section->sectionType->name }}</p>

        <a href="{{ route('sections.edit', $section->id) }}" class="btn">Редактировать</a>
        <form action="{{ route('sections.destroy', $section->id) }}" method="POST" style="display:inline-block;">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn danger" onclick="return confirm('Вы уверены?')">Удалить</button>
        </form>
        <a href="{{ route('sections.index') }}" class="btn">Назад к списку</a>

        <h4>Участники секции</h4>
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
                            <form
                                action="{{ route('section-student.withdraw', ['student' => $student->id, 'section' => $section->id]) }}"
                                method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Вы уверены, что хотите выписать этого суворовца из секции?')">Выписать</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
