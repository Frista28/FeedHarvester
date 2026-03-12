<x-layout title="{{ $article->title }}">
    <article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

        <nav class="mb-8">
            <a href="{{route('articles.index')}}"
               class="text-blue-600 hover:text-blue-800 flex items-center text-sm font-medium transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Назад к списку
            </a>
        </nav>

        <header class="mb-10 text-center">
            <div class="flex items-center justify-center space-x-2 text-gray-500 text-sm mb-4">
                <span class="font-semibold text-gray-900">{{ $article->authorName }}</span>
                <span>•</span>
                <time datetime="{{ $article->publishedAt?->toDateString() }}">
                    {{ $article->publishedAt?->translatedFormat('d F Y') }}
                </time>
                <span>•</span>
                <span class="flex items-center">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round"
                                                                              stroke-linejoin="round" stroke-width="2"
                                                                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                    {{ $article->uniqueViews }}
                </span>
            </div>

            <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 tracking-tight mb-6">
                {{ $article->title }}
            </h1>
        </header>

        @if($article->imageUrl)
            <div class="mb-12 rounded-2xl overflow-hidden shadow-xl">
                <img src="{{ $article->imageUrl }}" alt="{{ $article->title }}"
                     class="w-full h-auto object-cover max-h-[500px]">
            </div>
        @endif

        <div class="prose prose-lg prose-blue max-w-none text-gray-800 leading-relaxed">
            {!! nl2br(e($article->content)) !!}
        </div>

        <section class="mt-12 pt-12 border-t border-gray-100">
            <div class="max-w-2xl"><h2 class="text-xl font-bold text-gray-900 mb-6">Читайте также</h2>

                <div class="space-y-6">
                    @foreach($related as $relatedArticle)
                        <div class="group">
                            <h3 class="text-lg font-semibold text-gray-900 group-hover:text-blue-600 transition-colors">
                                <a href="{{ route('articles.show', $relatedArticle->slug) }}" class="flex items-start">
                            <span
                                class="mr-3 text-blue-500 opacity-0 group-hover:opacity-100 transition-opacity mt-1 hidden sm:inline">
                                &rarr;
                            </span>
                                    {{ $relatedArticle->title }}
                                </a>
                            </h3>
                            @if($relatedArticle->excerpt)
                                <p class="text-gray-500 text-sm mt-1 ml-0 sm:ml-7 line-clamp-2">
                                    {{ $relatedArticle->excerpt }}
                                </p>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

    </article>
</x-layout>
