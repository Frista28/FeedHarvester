<x-layout title="Авторизация">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 flex justify-center">

        <div class="w-full max-w-md">
            <div class="flex items-center justify-between mb-8">
                <h1 class="text-3xl font-extrabold text-gray-900">Вход</h1>
                <span class="h-1 flex-1 bg-blue-100 ml-4"></span>
            </div>

            <form method="POST" action="{{ route('login') }}"
                  class="bg-white p-8 border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                @csrf

                <div class="mb-5">
                    <label for="email" class="block text-sm font-bold text-gray-700 mb-2 uppercase tracking-wide">
                        Email
                    </label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}" required
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all placeholder-gray-400"
                           placeholder="example@mail.com">
                </div>

                <div class="mb-6">
                    <div class="flex justify-between mb-2">
                        <label for="password" class="text-sm font-bold text-gray-700 uppercase tracking-wide">
                            Пароль
                        </label>
                    </div>
                    <input type="password" name="password" id="password" required
                           class="w-full px-4 py-3 bg-gray-50 border border-gray-200 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
                </div>

                <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded-lg transition-colors shadow-lg shadow-blue-100 active:transform active:scale-[0.98]">
                    Войти
                </button>

                @if ($errors->any())
                    <div class="mt-4 p-3 bg-red-50 border-l-4 border-red-500 text-red-700 text-sm">
                        <div class="flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                      d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                                      clip-rule="evenodd"></path>
                            </svg>
                            {{ $errors->first() }}
                        </div>
                    </div>
                @endif
            </form>
        </div>

    </div>
</x-layout>
