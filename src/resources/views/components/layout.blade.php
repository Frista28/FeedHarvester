@props([
    'title'
])
    <!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>{{ $title }}</title>
</head>
<body class="bg-gray-50 min-h-screen">
<nav class="bg-white border-b border-gray-100 shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <div class="flex items-center">
                <a href="/" class="text-gray-500 hover:text-blue-600 transition-colors p-2 -ml-2" title="На главную">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                         stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                    </svg>
                </a>
            </div>

            <div class="flex items-center gap-4">
                @auth
                    <div class="flex items-center gap-3">
                        <span class="text-sm font-medium text-gray-700 bg-gray-100 px-3 py-1.5 rounded-full">
                            <a href="{{route('dashboard.index')}}">{{ auth()->user()->name }}</a>
                        </span>

                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit"
                                    class="text-sm font-bold text-gray-500 hover:text-red-600 transition-colors uppercase tracking-wider">
                                Выйти
                            </button>
                        </form>
                    </div>
                @else
                    <a href="{{ route('login') }}"
                       class="text-sm font-bold text-gray-700 hover:text-blue-600 transition-colors uppercase tracking-wider border-b-2 border-transparent hover:border-blue-600 py-1">
                        Вход
                    </a>
                @endauth
            </div>

        </div>
    </div>
</nav>

<main>
    {{ $slot }}
</main>

</body>
</html>
