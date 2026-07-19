<nav class="bg-white border-b border-gray-200 shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <a href="/" class="text-2xl font-bold text-red-600 flex items-center gap-2">
                    <img class="w-8 h-8" src="https://img.icons8.com/?size=100&id=2908&format=png&color=FA5252"
                        alt="Icon">
                    QuesHub
                </a>
            </div>

            <!-- Search Bar (Desktop) -->
            <div class="hidden md:flex flex-1 items-center justify-center px-8">
                <div class="w-full max-w-lg relative">
                    <form action="{{ route('feed') }}" method="GET">
                        <input type="text" name="q" value="{{ request('q') }}"
                            class="w-full bg-gray-100 border-transparent focus:bg-white focus:border-red-500 focus:ring-2 focus:ring-red-200 rounded-full py-2 pl-10 pr-4 block text-sm transition-colors"
                            placeholder="Search QuesHub...">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <img class="h-5 w-5 opacity-50" src="https://img.icons8.com/?size=100&id=132&format=png&color=000000" alt="">
                        </div>
                    </form>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <a href="{{ route('questions.create') }}"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-full text-sm font-medium transition-colors hidden sm:block text-center">
                    Add Question
                </a>
                <div class="hidden md:flex items-center gap-4 text-sm font-medium">
                    <a href="{{ route('feed') }}" class="text-gray-600 hover:text-gray-900 transition-colors">Feed</a>
                    @auth
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.reports') }}" class="text-red-600 hover:text-red-900 transition-colors font-bold">Reports</a>
                        @endif
                        <a href="{{ route('users.show', Auth::user()) }}" class="text-gray-600 hover:text-gray-900 transition-colors flex items-center gap-2">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=random" alt="Avatar" class="w-6 h-6 rounded-full">
                            {{ Auth::user()->name }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="text-gray-600 hover:text-red-600 transition-colors">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 transition-colors">Login</a>
                        <a href="{{ route('register') }}" class="text-gray-600 hover:text-gray-900 transition-colors">Register</a>
                    @endauth
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button class="text-gray-500 hover:text-gray-900">
                        <img class="h-6 w-6 opacity-50" src="https://img.icons8.com/?size=100&id=364&format=png&color=000000" alt="">
                    </button>
                </div>
            </div>
        </div>
    </div>
</nav>