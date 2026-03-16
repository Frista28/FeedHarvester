<x-layout title="Редактирование: {{ $article->title }}">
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
                Редактирование публикации
            </h1>
        </header>

        <form action="{{ route('dashboard.articles.update', $article->slug) }}" method="POST"
              enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="space-y-8">

                <div>
                    <label for="title" class="block text-sm font-bold text-gray-700 mb-2">Заголовок статьи</label>
                    <input type="text"
                           name="title"
                           id="title"
                           value="{{ old('title', $article->title) }}"
                           class="w-full px-4 py-3 rounded-xl border-gray-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-xl font-bold"
                           required>
                    @error('title')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="bg-gray-50 rounded-2xl p-6 border-2 border-dashed border-gray-200">
                    <label class="block text-sm font-bold text-gray-700 mb-4">Обложка публикации</label>

                    @if($article->imageUrl)
                        <div class="mb-6 rounded-lg overflow-hidden shadow-sm w-48">
                            <img src="{{ $article->imageUrl }}" alt="Current cover" class="w-full h-auto">
                            <p class="text-xs text-center bg-gray-200 py-1 text-gray-600">Текущее фото</p>
                        </div>
                    @endif

                    <input type="file"
                           name="image"
                           id="image"
                           class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition">
                    @error('image')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-1">
                        Краткое описание (отрывок)
                    </label>

                    <textarea
                        name="excerpt"
                        id="excerpt"
                        rows="3"
                        class="w-full px-3 py-2 border @error('excerpt') border-red-500 @else border-gray-300 @enderror rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                        placeholder="Введите краткое содержание статьи..."
                    >{{ old('excerpt', $article->excerpt ?? '') }}</textarea>

                    @error('excerpt')
                    <p class="mt-1 text-sm text-red-600 font-semibold">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="content" class="block text-sm font-bold text-gray-700 mb-2">Текст статьи</label>
                    <textarea name="content"
                              id="content"
                              rows="15"
                              class="w-full px-4 py-3 rounded-xl border-gray-200 shadow-sm focus:border-blue-500 focus:ring-blue-500 text-gray-800 leading-relaxed"
                              required>{{ old('content', $article->content) }}</textarea>
                    @error('content')
                    <p class="text-red-500 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between pt-8 border-t border-gray-100">
                    <button type="button"
                            onclick="confirm('Вы уверены?') ? window.location.href='{{ route('dashboard.index') }}' : null"
                            class="text-gray-500 hover:text-gray-700 font-medium">
                        Отменить изменения
                    </button>

                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-blue-200 transition-all transform hover:-translate-y-0.5">
                        Сохранить публикацию
                    </button>
                </div>

            </div>
        </form>
    </div>
</x-layout>
