<x-layout title="Личный кабинет">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <section>
            <div class="flex items-center justify-between mb-8">
                <h1 class="text-3xl font-extrabold text-gray-900">Управление новостями</h1>
                <div class="flex items-center gap-4">
                    <span class="hidden sm:block h-px w-24 bg-gray-200"></span>

                    @hasrole('admin')
                    <a href="{{ route('dashboard.parsing-logs.index') }}"
                       class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition">
                        Логи парсера
                    </a>
                    <form action="{{ route('dashboard.settings.toggle') }}"
                          method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition">
                            {{ $parser_enabled_setting ? 'Парсер включен' : 'Парсер выключен' }}
                        </button>
                    </form>
                    @endhasrole
                    <a href="{{ route('dashboard.articles.create') }}"
                       class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition">
                        Добавить новость
                    </a>
                </div>
            </div>

            <div class="bg-white shadow overflow-hidden sm:rounded-md border border-gray-100">
                <ul role="list" class="divide-y divide-gray-200">
                    @forelse($latestArticles as $article)
                        <li>
                            <div class="flex items-center justify-between p-4 sm:px-6 hover:bg-gray-50 transition">
                                <div class="min-w-0 flex-1 pr-4">
                                    <div class="flex items-center gap-3">
                                        <a target="_blank" href="{{ route('articles.show', $article->slug) }}"
                                           class="text-lg font-semibold text-gray-900 hover:text-blue-600 truncate">
                                            {{ $article->title }}
                                        </a>
                                        @if($article->isPublished)
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-green-100 text-green-800">Опубликовано</span>
                                        @else
                                            <span
                                                class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-yellow-100 text-yellow-800">Черновик</span>
                                        @endif
                                    </div>
                                    <div class="mt-1 flex items-center text-sm text-gray-500">
                                        <span
                                            class="truncate">{{ $article->excerpt ?? 'Описание отсутствует...' }}</span>
                                        <span class="mx-2 text-gray-300">•</span>
                                        <time datetime="{{ $article->publishedAt?->toIso8601String() }}">
                                            {{ $article->publishedAt?->format('d.m.Y H:i') }}
                                        </time>
                                    </div>
                                </div>

                                <div class="flex items-center gap-3 ml-4">
                                    @can('publish', $article)
                                        @if(!$article->isPublished)
                                            <form action="{{ route('dashboard.articles.publish', $article->slug) }}"
                                                  method="POST">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="p-2 transition text-gray-400 hover:text-green-600"
                                                        title="Опубликовать">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                              stroke-width="2"
                                                              d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        @endif
                                    @endcan

                                    @can('update', $article)
                                        <a href="{{ route('dashboard.articles.edit', $article->slug) }}"
                                           class="p-2 text-gray-400 hover:text-blue-600 transition"
                                           title="Редактировать">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                    @endcan

                                    @can('delete', $article)
                                        <form action="{{ route('dashboard.articles.destroy', $article->slug) }}"
                                              method="POST"
                                              onsubmit="return confirm('Вы уверены, что хотите удалить эту новость?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="p-2 text-gray-400 hover:text-red-600 transition"
                                                    title="Удалить">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                     viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                          stroke-width="2"
                                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="p-10 text-center text-gray-500">
                            У вас пока нет созданных новостей.
                        </li>
                    @endforelse
                </ul>
            </div>

            <div class="mt-8">
                {{ $latestArticles->links() }}
            </div>
        </section>

    </div>
</x-layout>
