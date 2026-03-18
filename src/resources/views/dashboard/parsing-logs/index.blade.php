<x-layout title="Логи парсера">

    <div class="max-w-7xl mx-auto px-4 py-10">

        <form method="GET" class="mb-6 bg-white p-4 rounded shadow flex flex-wrap gap-4 items-end">

            <div>
                <label class="block text-sm text-gray-600">Уровень</label>
                <select name="level" class="border rounded px-2 py-1">
                    <option value="">Все</option>
                    @foreach($levels as $level)
                        <option value="{{ $level->value }}"
                            @selected(request('level') === $level->value)>
                            {{ strtoupper($level->value) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-sm text-gray-600">С даты</label>
                <input type="date" name="date_from"
                       value="{{ request('date_from') }}"
                       class="border rounded px-2 py-1">
            </div>

            <div>
                <label class="block text-sm text-gray-600">По дату</label>
                <input type="date" name="date_to"
                       value="{{ request('date_to') }}"
                       class="border rounded px-2 py-1">
            </div>

            <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded text-sm">
                Фильтровать
            </button>

            <a href="{{ route('dashboard.parsing-logs.index') }}"
               class="text-gray-500 text-sm">
                Сбросить
            </a>
        </form>

        <div class="bg-white shadow rounded border overflow-hidden">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left text-gray-600">
                <tr>
                    <th class="px-4 py-2">Дата</th>
                    <th class="px-4 py-2">Уровень</th>
                    <th class="px-4 py-2">Сообщение</th>
                    <th class="px-4 py-2">Контекст</th>
                </tr>
                </thead>

                <tbody class="divide-y">
                @forelse($logs as $log)
                    <tr class="hover:bg-gray-50">

                        <td class="px-4 py-2">
                            {{ $log->created_at->format('d.m.Y H:i:s') }}
                        </td>

                        <td class="px-4 py-2">
                            @php $color = $log->level->color(); @endphp

                            <span class="px-2 py-0.5 text-xs rounded bg-{{ $color }}-100 text-{{ $color }}-800">
                                {{ strtoupper($log->level->value) }}
                            </span>
                        </td>

                        <td class="px-4 py-2 max-w-xs">
                            {{ $log->message }}
                        </td>

                        <td class="px-4 py-2">
                            @if($log->context)
                                <details>
                                    <summary class="cursor-pointer text-blue-600">
                                        Показать
                                    </summary>
                                    <pre class="text-xs mt-2 bg-gray-50 p-2 rounded overflow-x-auto">
{{ json_encode($log->context, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}
                                    </pre>
                                </details>
                            @endif
                        </td>

                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center p-6 text-gray-500">
                            Логи не найдены
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $logs->links() }}
        </div>

    </div>

</x-layout>
