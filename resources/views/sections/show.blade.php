@extends('layouts.app')

@section('title', 'Секция - ' . $section->name)

@section('content')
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
@endsection
