@extends('layouts.app')

@section('title', 'Редактировать Секцию')

@section('content')
    <h1>Редактировать Секцию</h1>
    <form action="{{ route('sections.update', $section->id) }}" method="POST" class="form">
        @csrf
        @method('PUT')
        <label for="name">Название:</label>
        <input type="text" id="name" name="name" value="{{ $section->name }}" required>

        <label for="description">Описание:</label>
        <textarea id="description" name="description">{{ $section->description }}</textarea>

        <label for="section_type_id">Тип секции:</label>
        <select id="section_type_id" name="section_type_id">
            @foreach ($sectionTypes as $type)
                <option value="{{ $type->id }}" @if ($type->id == $section->section_type_id) selected @endif>
                    {{ $type->name }}
                </option>
            @endforeach
        </select>

        <button type="submit" class="btn">Сохранить изменения</button>
    </form>
@endsection
