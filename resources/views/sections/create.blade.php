@extends('layouts.app')

@section('title', 'Создать Секцию')

@section('content')
    <h1>Создать Секцию</h1>
    <form action="{{ route('sections.store') }}" method="POST" class="form">
        @csrf
        <label for="name">Название:</label>
        <input type="text" id="name" name="name" required>

        <label for="description">Описание:</label>
        <textarea id="description" name="description"></textarea>

        <label for="section_type_id">Тип секции:</label>
        <select id="section_type_id" name="section_type_id">
            @foreach ($sectionTypes as $type)
                <option value="{{ $type->id }}">{{ $type->name }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn">Создать</button>
    </form>
@endsection
