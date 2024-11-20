@extends('layouts.app')

@section('content')
    <div class="container form-container">
        <h2 class="form-heading">Добавление суворовца</h2>
        <form action="{{ route('students.store') }}" method="POST" class="form">
            @csrf

            <div class="form-group">
                <label for="surname">Фамилия:</label>
                <input type="text" name="surname" id="surname" class="form-control" value="{{ old('surname') }}" required>
            </div>

            <div class="form-group">
                <label for="name">Имя:</label>
                <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}"
                    required>
            </div>

            <div class="form-group">
                <label for="patronymic">Отчество (если есть):</label>
                <input type="text" name="patronymic" id="patronymic" class="form-control"
                    value="{{ old('patronymic') }}">
            </div>

            <div class="form-group">
                <label for="class_id">Класс:</label>
                <select name="class_id" id="class_id" class="form-control" required>
                    @foreach ($classes as $class)
                        <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>
                            {{ $class->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Добавить</button>
        </form>
    </div>
@endsection
