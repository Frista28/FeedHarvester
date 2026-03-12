<x-layout title="Главная страница">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <section class="mb-12">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-3xl font-extrabold text-gray-900">Популярные новости</h1>
                <span class="h-1 flex-1 bg-blue-100 ml-4"></span>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($popularArticles as $article)
                    <a target="_blank" href="/articles/{{$article->slug}}"
                       class="group p-6 bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md hover:border-blue-300 transition-all">
                        <div class="flex items-center gap-2 mb-2">
                            <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2.5 py-0.5 rounded uppercase">Топ</span>
                            <span
                                class="text-gray-400 text-xs">Просмотров за последние 7 дней: {{ $article->uniqueViews }}</span>
                        </div>
                        <h2 class="text-xl font-bold text-gray-800 group-hover:text-blue-600 transition-colors">
                            {{ $article->title }}
                        </h2>
                    </a>
                @endforeach
            </div>
        </section>

        <section>
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-3xl font-extrabold text-gray-900">Последние новости</h1>
                <span class="h-1 flex-1 bg-gray-100 ml-4"></span>
            </div>

            <div class="space-y-4">
                @foreach($latestArticles as $article)
                    <article
                        class="flex flex-col md:flex-row justify-between p-4 bg-white border-b border-gray-100 hover:bg-gray-50 transition">
                        <div class="flex-1">
                            <a target="_blank" href="/articles/{{$article->slug}}"
                               class="text-lg font-semibold text-gray-900 hover:text-blue-500">
                                {{ $article->title }}
                            </a>
                            <p class="text-gray-500 text-sm mt-1 line-clamp-2">
                                {{ $article->excerpt ?? 'Краткое описание статьи отсутствует...' }}
                            </p>
                        </div>
                        <div class="mt-2 md:mt-0 md:ml-4 text-sm text-gray-400 whitespace-nowrap">
                            {{ $article->publishedAt?->format('d.m.Y H:i') }}
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-10 px-4">
                {{ $latestArticles->links() }}
            </div>
        </section>

    </div>
</x-layout>
