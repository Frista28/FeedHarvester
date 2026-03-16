<x-layout title="Новая публикация">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <nav class="mb-8">
            <a href="{{ route('dashboard.index') }}"
               class="text-blue-600 hover:text-blue-800 flex items-center text-sm font-medium transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Назад в кабинет
            </a>
        </nav>

        <header class="mb-10">
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                Создание новой публикации
            </h1>
        </header>

        <form action="{{ route('dashboard.articles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="space-y-8">

                <div>
                    <label for="title" class="block text-sm font-bold text-gray-700 mb-2">Заголовок статьи</label>
                    <input type="text"
                           name="title"
                           id="title"
                           value="{{ old('title') }}"
                           placeholder="Введите название статьи"
                           class="w-full px-4 py-3 rounded-xl border-gray-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-xl font-bold"
                           required>
                    @error('title')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="bg-gray-50 rounded-2xl p-6 border-2 border-dashed border-gray-200">
                    <label class="block text-sm font-bold text-gray-700 mb-4">Обложка публикации</label>

                    <input type="file"
                           name="image"
                           id="image"
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">

                    @error('image')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="excerpt" class="block text-sm font-bold text-gray-700 mb-2">
                        Краткое описание
                    </label>

                    <textarea
                        name="excerpt"
                        id="excerpt"
                        rows="3"
                        class="w-full px-4 py-3 border border-gray-200 rounded-xl shadow-sm focus:border-blue-500 focus:ring-blue-500"
                        placeholder="Краткий анонс для списка статей..."
                    >{{ old('excerpt') }}</textarea>

                    @error('excerpt')
                    <p class="mt-1 text-sm text-red-600 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="content" class="block text-sm font-bold text-gray-700 mb-2">Текст статьи</label>
                    <textarea name="content"
                              id="content"
                              rows="15"
                              placeholder="Начните писать здесь..."
                              class="w-full px-4 py-3 rounded-xl border-gray-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-gray-800 leading-relaxed"
                              required>{{ old('content') }}</textarea>
                    @error('content')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between pt-8 border-t border-gray-100">
                    <a href="{{ route('dashboard.index') }}"
                       class="text-gray-500 hover:text-gray-700 font-medium">
                        Отменить
                    </a>

                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-0.5">
                        Опубликовать статью
                    </button>
                </div>

            </div>
        </form>
    </div>
</x-layout>
