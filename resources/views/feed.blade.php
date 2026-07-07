@extends('layouts.app')

@section('title', 'QuesHub - Home')

@section('content')
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Main Feed -->
        <div class="lg:w-3/4">
            <div class="flex items-center justify-between mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Recent Questions</h1>
                <div class="flex gap-2">
                    <button
                        class="bg-gray-200 text-gray-700 px-4 py-2 rounded-md text-sm font-medium hover:bg-gray-300">Newest</button>
                    <button
                        class="bg-white text-gray-600 px-4 py-2 rounded-md border border-gray-200 text-sm font-medium hover:bg-gray-50">Most
                        Voted</button>
                </div>
            </div>

            <div class="space-y-4">
                <!-- Static Question Card 1 -->
                <div
                    class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover:border-red-300 transition-colors">
                    <div class="flex gap-4">
                        <!-- Voting Column -->
                        <div class="flex flex-col items-center gap-2">
                            <button class="text-gray-400 hover:text-red-500">
                                <img class="w-6 h-6" src="https://img.icons8.com/?size=100&id=p4GKpK6kR11d&format=png&color=FA5252" alt="">
                            </button>
                            <span class="font-bold text-gray-700">42</span>
                            <button class="text-gray-400 hover:text-blue-500">
                                <img class="w-6 h-6" src="https://img.icons8.com/?size=100&id=wWIe68VyU6Qt&format=png&color=FA5252" alt="">
                            </button>
                        </div>

                        <!-- Content -->
                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2 text-xs text-gray-500">
                                <img src="https://ui-avatars.com/api/?name=Taki+Tahmid&background=random" alt="Avatar"
                                    class="w-6 h-6 rounded-full">
                                <span class="font-medium text-gray-700">Taki Tahmid</span>
                                <span>•</span>
                                <span>2 hours ago</span>
                            </div>
                            <a href="#" class="block text-xl font-bold text-gray-900 mb-2 hover:text-red-600">What are the
                                best practices for learning Laravel 11?</a>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">I am starting to learn Laravel for my web
                                development course. I have some background in basic PHP, but the framework feels a bit
                                overwhelming. What is the best way to approach it?</p>

                            <div class="flex items-center justify-between">
                                <div class="flex gap-2">
                                    <span
                                        class="bg-red-50 text-red-600 px-2 py-1 rounded-md text-xs font-medium">Laravel</span>
                                    <span
                                        class="bg-gray-100 text-gray-600 px-2 py-1 rounded-md text-xs font-medium">PHP</span>
                                    <span class="bg-gray-100 text-gray-600 px-2 py-1 rounded-md text-xs font-medium">Web
                                        Development</span>
                                </div>
                                <div class="flex items-center gap-4 text-sm text-gray-500">
                                    <span class="flex items-center gap-1">
                                        <img class="w-4 h-4" src="https://img.icons8.com/?size=100&id=61637&format=png&color=FA5252" alt="">
                                        5 Answers
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <img class="w-4 h-4" src="https://img.icons8.com/?size=100&id=85130&format=png&color=FA5252" alt="">
                                        120 Views
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Static Question Card 2 -->
                <div
                    class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 hover:border-red-300 transition-colors">
                    <div class="flex gap-4">
                        <div class="flex flex-col items-center gap-2">
                            <button class="text-gray-400 hover:text-red-500">
                                <img class="w-6 h-6" src="https://img.icons8.com/?size=100&id=p4GKpK6kR11d&format=png&color=FA5252" alt="">
                            </button>
                            <span class="font-bold text-gray-700">15</span>
                            <button class="text-gray-400 hover:text-blue-500">
                                <img class="w-6 h-6" src="https://img.icons8.com/?size=100&id=wWIe68VyU6Qt&format=png&color=FA5252" alt="">
                            </button>
                        </div>

                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-2 text-xs text-gray-500">
                                <img src="https://ui-avatars.com/api/?name=Sulaiman+Shakil&background=random" alt="Avatar"
                                    class="w-6 h-6 rounded-full">
                                <span class="font-medium text-gray-700">Sulaiman Shakil</span>
                                <span>•</span>
                                <span>5 hours ago</span>
                            </div>
                            <a href="#" class="block text-xl font-bold text-gray-900 mb-2 hover:text-red-600">Why should we
                                use Tailwind CSS over Bootstrap?</a>
                            <p class="text-gray-600 text-sm mb-4 line-clamp-2">I've been using Bootstrap for years, and now
                                everyone is talking about Tailwind. It seems like it clutters the HTML. What are the actual
                                benefits of switching?</p>

                            <div class="flex items-center justify-between">
                                <div class="flex gap-2">
                                    <span
                                        class="bg-blue-50 text-blue-600 px-2 py-1 rounded-md text-xs font-medium">CSS</span>
                                    <span
                                        class="bg-gray-100 text-gray-600 px-2 py-1 rounded-md text-xs font-medium">Tailwind</span>
                                    <span
                                        class="bg-gray-100 text-gray-600 px-2 py-1 rounded-md text-xs font-medium">Design</span>
                                </div>
                                <div class="flex items-center gap-4 text-sm text-gray-500">
                                    <span class="flex items-center gap-1">
                                        <img class="w-4 h-4" src="https://img.icons8.com/?size=100&id=61637&format=png&color=FA5252" alt="">
                                        8 Answers
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <img class="w-4 h-4" src="https://img.icons8.com/?size=100&id=85130&format=png&color=FA5252" alt="">
                                        250 Views
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Pagination -->
            <div class="mt-8 flex justify-center">
                <div class="flex gap-1">
                    <button
                        class="px-4 py-2 border border-gray-200 text-gray-400 bg-gray-50 rounded-l-md cursor-not-allowed">Previous</button>
                    <button class="px-4 py-2 border border-gray-200 text-white bg-red-600 font-medium">1</button>
                    <button
                        class="px-4 py-2 border border-gray-200 text-gray-700 bg-white hover:bg-gray-50 font-medium">2</button>
                    <button
                        class="px-4 py-2 border border-gray-200 text-gray-700 bg-white hover:bg-gray-50 font-medium">3</button>
                    <button
                        class="px-4 py-2 border border-gray-200 text-gray-700 bg-white rounded-r-md hover:bg-gray-50 font-medium">Next</button>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:w-1/4">
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-6">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Popular Topics</h3>
                <div class="flex flex-wrap gap-2">
                    <a href="#"
                        class="bg-gray-100 hover:bg-red-50 hover:text-red-600 text-gray-700 px-3 py-1.5 rounded-full text-sm font-medium transition-colors">Technology
                        (120)</a>
                    <a href="#"
                        class="bg-gray-100 hover:bg-red-50 hover:text-red-600 text-gray-700 px-3 py-1.5 rounded-full text-sm font-medium transition-colors">Programming
                        (85)</a>
                    <a href="#"
                        class="bg-gray-100 hover:bg-red-50 hover:text-red-600 text-gray-700 px-3 py-1.5 rounded-full text-sm font-medium transition-colors">Science
                        (64)</a>
                    <a href="#"
                        class="bg-gray-100 hover:bg-red-50 hover:text-red-600 text-gray-700 px-3 py-1.5 rounded-full text-sm font-medium transition-colors">Mathematics
                        (42)</a>
                    <a href="#"
                        class="bg-gray-100 hover:bg-red-50 hover:text-red-600 text-gray-700 px-3 py-1.5 rounded-full text-sm font-medium transition-colors">History
                        (30)</a>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Top Contributors</h3>
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <img src="https://ui-avatars.com/api/?name=Rupam+Bose&background=random" alt="Avatar"
                            class="w-10 h-10 rounded-full">
                        <div>
                            <p class="text-sm font-bold text-gray-900">Rupom Bose</p>
                            <p class="text-xs text-gray-500">2.5k Reputation</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        <img src="https://ui-avatars.com/api/?name=Mehedi+Hasan&background=random" alt="Avatar"
                            class="w-10 h-10 rounded-full">
                        <div>
                            <p class="text-sm font-bold text-gray-900">Mehedi Hasan</p>
                            <p class="text-xs text-gray-500">1.8k Reputation</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
