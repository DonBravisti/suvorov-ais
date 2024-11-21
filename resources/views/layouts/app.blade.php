<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Секции')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>
    <header>
        <nav>
            <a href="{{ route('sections.index') }}">Секции</a> |
            <a href="{{ route('students.index') }}">Суворовцы</a> |
            <a href="{{ route('section-schedule.index') }}">Расписание секций</a> |
            <a href="{{ route('section-students.create') }}">Записать суворовца на секцию</a> |
            <a href="{{ route('section-analytics.index') }}">Загруженность секций</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <p>&copy; 2024 Северо-Кавказское суворовское военное училище.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
