@extends('layouts.app')

@section('title', 'Question Detail - QuesHub')

@section('content')
    <div class="flex flex-col lg:flex-row gap-8">
        <!-- Main Content -->
        <div class="lg:w-3/4">

            <!-- Question Section -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-6">
                <div class="flex gap-4">
                    <!-- Question Voting -->
                    <div class="flex flex-col items-center gap-2">
                        <button class="text-gray-400 hover:text-red-500">
                            <img class="w-8 h-8"
                                src="https://img.icons8.com/?size=100&id=p4GKpK6kR11d&format=png&color=FA5252" alt="">
                        </button>
                        <span class="font-bold text-gray-700 text-lg">42</span>
                        <button class="text-gray-400 hover:text-blue-500">
                            <img class="w-8 h-8"
                                src="https://img.icons8.com/?size=100&id=wWIe68VyU6Qt&format=png&color=FA5252" alt="">
                        </button>
                    </div>

                    <!-- Question Content -->
                    <div class="flex-1">
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-center gap-3">
                                <img src="https://ui-avatars.com/api/?name=Taki+Tahmid&background=random" alt="Avatar"
                                    class="w-10 h-10 rounded-full">
                                <div>
                                    <a href="/profile" class="font-bold text-gray-900 hover:text-red-600">Taki Tahmid</a>
                                    <p class="text-xs text-gray-500">Asked 2 hours ago</p>
                                </div>
                            </div>
                            <div class="text-gray-400">
                                <button class="hover:text-gray-600 p-1">
                                    <img class="w-5 h-5"
                                        src="https://img.icons8.com/?size=100&id=102729&format=png&color=FA5252" alt="">

                                </button>
                            </div>
                        </div>

                        <h1 class="text-2xl font-bold text-gray-900 mb-4">What are the best practices for learning Laravel
                            11?</h1>

                        <div class="prose max-w-none text-gray-700 mb-6">
                            <p>I am starting to learn Laravel for my web development course. I have some background in basic
                                PHP, but the framework feels a bit overwhelming.</p>
                            <p>I see there are many ways to do things like routing, database queries, and view rendering.
                                What is the best way to approach it? Should I focus on eloquent first, or routing? Are there
                                any specific tutorials or documentation sections I should memorize?</p>
                            <p>Any tips for a beginner would be highly appreciated!</p>
                        </div>

                        <div class="flex flex-wrap gap-2 mb-6">
                            <span class="bg-red-50 text-red-600 px-3 py-1 rounded-md text-sm font-medium">Laravel</span>
                            <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-md text-sm font-medium">PHP</span>
                            <span class="bg-gray-100 text-gray-600 px-3 py-1 rounded-md text-sm font-medium">Web
                                Development</span>
                        </div>

                        <div class="flex items-center gap-6 text-sm text-gray-500 border-t border-gray-100 pt-4">
                            <span class="flex items-center gap-1">
                                <img class="w-5 h-5" src="https://img.icons8.com/?size=100&id=61637&format=png&color=FA5252"
                                    alt="">
                                5 Answers
                            </span>
                            <span class="flex items-center gap-1">
                                <img class="w-5 h-5" src="https://img.icons8.com/?size=100&id=85130&format=png&color=FA5252"
                                    alt="">

                                120 Views
                            </span>
                            <button
                                class="flex items-center gap-1 hover:text-red-600 ml-auto font-medium text-red-500 transition-colors">
                                <img class="w-5 h-5"
                                    src="https://img.icons8.com/?size=100&id=100038&format=png&color=FA5252" alt="">

                                Share
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Answers Section -->
            <h2 class="text-xl font-bold text-gray-900 mb-4">5 Answers</h2>

            <div class="space-y-6 mb-8">
                <!-- Answer 1 -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <div class="flex gap-4">
                        <div class="flex flex-col items-center gap-2">
                            <button class="text-gray-400 hover:text-red-500">
                                <img class="w-6 h-6" src="https://img.icons8.com/?size=100&id=p4GKpK6kR11d&format=png&color=FA5252" alt="">
                            </button>
                            <span class="font-bold text-gray-700">18</span>
                            <button class="text-gray-400 hover:text-blue-500">
                                <img class="w-6 h-6" src="https://img.icons8.com/?size=100&id=wWIe68VyU6Qt&format=png&color=FA5252" alt="">
                            </button>
                        </div>

                        <div class="flex-1">
                            <div class="flex items-center justify-between mb-3">
                                <div class="flex items-center gap-2">
                                    <img src="https://ui-avatars.com/api/?name=Sulaiman+Shakil&background=random"
                                        alt="Avatar" class="w-8 h-8 rounded-full">
                                    <div>
                                        <a href="/profile"
                                            class="font-bold text-sm text-gray-900 hover:text-red-600">Sulaiman Shakil</a>
                                        <p class="text-xs text-gray-500">Answered 1 hour ago</p>
                                    </div>
                                </div>
                                <span
                                    class="bg-green-100 text-green-700 px-2 py-1 rounded-md text-xs font-bold flex items-center gap-1">
                                    <img class="w-4 h-4" src="https://img.icons8.com/?size=100&id=59830&format=png&color=FA5252" alt="">
                                    Best Answer
                                </span>
                            </div>

                            <div class="prose max-w-none text-gray-700 text-sm mb-4">
                                <p>The best way to start is by following the official Laravel Bootcamp. It's designed
                                    exactly for this scenario and walks you through building a modern application using
                                    either Livewire or Inertia.js.</p>
                                <p>Don't memorize everything. Focus on the core concepts first:</p>
                                <ul>
                                    <li><strong>Routing:</strong> Learn how to map URLs to controllers.</li>
                                    <li><strong>Eloquent ORM:</strong> This is Laravel's superpower for databases.</li>
                                    <li><strong>Blade Templates:</strong> Since you're using Blade, master the layouts and
                                        directives.</li>
                                </ul>
                            </div>

                            <div class="flex gap-4 text-xs font-medium text-gray-500 mt-2">
                                <button class="hover:text-red-600 transition-colors">Reply</button>
                                <button class="hover:text-gray-900 transition-colors">Report</button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Answer 2 -->
                <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                    <div class="flex gap-4">
                        <div class="flex flex-col items-center gap-2">
                            <button class="text-gray-400 hover:text-red-500">
                                <img class="w-6 h-6" src="https://img.icons8.com/?size=100&id=p4GKpK6kR11d&format=png&color=FA5252" alt="">
                            </button>
                            <span class="font-bold text-gray-700">5</span>
                            <button class="text-gray-400 hover:text-blue-500">
                                <img class="w-6 h-6" src="https://img.icons8.com/?size=100&id=wWIe68VyU6Qt&format=png&color=FA5252" alt="">
                            </button>
                        </div>

                        <div class="flex-1">
                            <div class="flex items-center gap-2 mb-3">
                                <img src="https://ui-avatars.com/api/?name=Rupom+Bose&background=random" alt="Avatar"
                                    class="w-8 h-8 rounded-full">
                                <div>
                                    <a href="/profile" class="font-bold text-sm text-gray-900 hover:text-red-600">Rupom
                                        Bose</a>
                                    <p class="text-xs text-gray-500">Answered 45 mins ago</p>
                                </div>
                            </div>

                            <div class="prose max-w-none text-gray-700 text-sm mb-4">
                                <p>I would highly recommend watching the "Laravel 8 From Scratch" series on Laracasts (even
                                    though we are on Laravel 11 now, the fundamentals are the same). It is free and explains
                                    the concepts wonderfully.</p>
                            </div>

                            <div class="flex gap-4 text-xs font-medium text-gray-500 mt-2">
                                <button class="hover:text-red-600 transition-colors">Reply</button>
                                <button class="hover:text-gray-900 transition-colors">Report</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Write Answer Form -->
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Your Answer</h3>
                <form action="#" method="POST">
                    <textarea rows="6"
                        class="w-full px-4 py-3 border border-gray-300 rounded-md focus:ring-red-500 focus:border-red-500 outline-none transition-colors mb-4 resize-none"
                        placeholder="Write your answer here... Be descriptive and helpful!"></textarea>
                    <div class="flex justify-end">
                        <button type="button"
                            class="bg-red-600 text-white px-6 py-2.5 rounded-md font-medium hover:bg-red-700 transition-colors shadow-sm">
                            Post Answer
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:w-1/4">
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-6 text-center">
                <img src="https://ui-avatars.com/api/?name=Taki+Tahmid&background=random" alt="Avatar"
                    class="w-20 h-20 rounded-full mx-auto mb-3">
                <h3 class="text-lg font-bold text-gray-900">Taki Tahmid</h3>
                <p class="text-sm text-gray-500 mb-4">Web Developer Student</p>
                <div class="flex justify-center gap-4 text-sm font-medium mb-4">
                    <div class="text-center">
                        <span class="block text-gray-900">12</span>
                        <span class="text-gray-500 text-xs">Questions</span>
                    </div>
                    <div class="text-center">
                        <span class="block text-gray-900">45</span>
                        <span class="text-gray-500 text-xs">Answers</span>
                    </div>
                </div>
                <a href="/profile"
                    class="block w-full py-2 bg-gray-100 hover:bg-gray-200 text-gray-800 rounded-md text-sm font-medium transition-colors">View
                    Profile</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Related Questions</h3>
                <div class="space-y-4">
                    <a href="#" class="block group">
                        <h4 class="text-sm font-bold text-gray-800 group-hover:text-red-600 mb-1">How to setup Vue with
                            Laravel Breeze?</h4>
                        <p class="text-xs text-gray-500">15 Answers • 342 Views</p>
                    </a>
                    <a href="#" class="block group">
                        <h4 class="text-sm font-bold text-gray-800 group-hover:text-red-600 mb-1">Understanding Middleware
                            in Laravel</h4>
                        <p class="text-xs text-gray-500">8 Answers • 120 Views</p>
                    </a>
                    <a href="#" class="block group">
                        <h4 class="text-sm font-bold text-gray-800 group-hover:text-red-600 mb-1">Best way to structure
                            controllers?</h4>
                        <p class="text-xs text-gray-500">22 Answers • 560 Views</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection