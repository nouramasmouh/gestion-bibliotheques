<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Gestion des bibliothèques')</title>
    <link rel="stylesheet" href="{{ asset('css/bibliotheque.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="topbar-inner">
            <a class="brand" href="{{ route('bibliotheques.index') }}">
                Gestion des bibliothèques
            </a>

            @include('partials.navigation')
        </div>
    </header>

    <main>
        @if (session('success'))
            <p class="message" role="status">{{ session('success') }}</p>
        @endif

        @if (session('error'))
            <p class="message" role="alert">{{ session('error') }}</p>
        @endif

        @yield('content')
    </main>
</body>
</html>