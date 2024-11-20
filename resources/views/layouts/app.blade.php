<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Секции')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <header>
        <nav>
            <a href="{{ route('sections.index') }}">Секции</a> |
            <a href="{{ route('students.index') }}">Суворовцы</a> |
            <a href="{{ route('section-schedule.index') }}">Расписание секций</a> |
            <a href="{{ route('section-students.create') }}">Записать суворовца на секцию</a> |
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>&copy; 2024 Все права защищены.</p>
    </footer>
</body>

</html>
