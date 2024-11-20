@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Список секций</h1>
        <a href="{{ route('sections.create') }}" class="btn btn-primary mb-3">Добавить секцию</a>

        @if ($sections->isEmpty())
            <p>Секции отсутствуют.</p>
        @else
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>№</th>
                        <th>Название секции</th>
                        <th>Описание</th>
                        <th>Тип секции</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($sections as $index => $section)
                        <tr>
                            <td class="id-column">{{ $index + 1 }}</td>
                            <td>{{ $section->name }}</td>
                            <td class="description-column">{{ $section->description }}</td>
                            <td>{{ $section->sectionType->name ?? 'Не указан' }}</td>
                            <td class="actions-column">
                                <a href="{{ route('sections.show', $section->id) }}" class="btn btn-info btn-sm">Просмотр</a>
                                <a href="{{ route('sections.edit', $section->id) }}"
                                    class="btn btn-warning btn-sm">Редактировать</a>
                                <form action="{{ route('sections.destroy', $section->id) }}" method="POST"
                                    style="display:inline;">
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
        @endif
    </div>
@endsection
