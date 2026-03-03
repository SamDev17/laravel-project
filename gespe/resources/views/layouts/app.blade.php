<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-500 p-4 text-white">
        <a href="{{ route('projects.index') }}" class="mr-4">Projets</a>
        <a href="{{ route('teams.index') }}" class="mr-4">Équipes</a>
        <a href="{{ route('tasks.index') }}" class="mr-4">Tâches</a>
        <span>{{ auth()->user()->name }}</span>
    </nav>
    <div class="p-6">
        @yield('content')
    </div>
</body>
</html>