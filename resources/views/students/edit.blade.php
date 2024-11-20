@extends('layouts.app')

@section('content')
    <div class="container form-container">
        <h2 class="form-heading">Редактирование суворовца</h2>
        <form action="{{ route('students.update', $student->id) }}" method="POST" class="form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="surname">Фамилия:</label>
                <input type="text" name="surname" id="surname" class="form-control"
                    value="{{ old('surname', $student->surname) }}" required>
            </div>

            <div class="form-group">
                <label for="name">Имя:</label>
                <input type="text" name="name" id="name" class="form-control"
                    value="{{ old('name', $student->name) }}" required>
            </div>

            <div class="form-group">
                <label for="patronymic">Отчество (если есть):</label>
                <input type="text" name="patronymic" id="patronymic" class="form-control"
                    value="{{ old('patronymic', $student->patronymic) }}">
            </div>

            <div class="form-group">
                <label for="class_id">Класс:</label>
                <select name="class_id" id="class_id" class="form-control" required>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" {{ $student->class_id == $class->id ? 'selected' : '' }}>
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Сохранить изменения</button>
        </form>
    </div>
@endsection
