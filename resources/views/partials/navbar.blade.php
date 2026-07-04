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
                    <input type="text"
                        class="w-full bg-gray-100 border-transparent focus:bg-white focus:border-red-500 focus:ring-2 focus:ring-red-200 rounded-full py-2 pl-10 pr-4 block text-sm transition-colors"
                        placeholder="Search QuesHub...">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                        <svg class="h-5 w-5 text-gray-400" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                clip-rule="evenodd" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <button
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-full text-sm font-medium transition-colors hidden sm:block">
                    Add Question
                </button>
                <div class="hidden md:flex items-center gap-4 text-sm font-medium">
                    <a href="/feed" class="text-gray-600 hover:text-gray-900 transition-colors">Feed</a>
                    <a href="/login" class="text-gray-600 hover:text-gray-900 transition-colors">Login</a>
                    <a href="/register" class="text-gray-600 hover:text-gray-900 transition-colors">Register</a>
                </div>

                <!-- Mobile menu button -->
                <div class="md:hidden flex items-center">
                    <button class="text-gray-500 hover:text-gray-900">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</nav>